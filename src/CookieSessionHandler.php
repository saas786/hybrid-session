<?php

namespace Hybrid\Session;

use Hybrid\Cookie\Contracts\QueueingFactory as CookieJar;
use Hybrid\Tools\InteractsWithTime;
use SessionHandlerInterface;
use Symfony\Component\HttpFoundation\Request;

class CookieSessionHandler implements SessionHandlerInterface {

    use InteractsWithTime;

    /**
     * The cookie jar instance.
     *
     * @var \Hybrid\Cookie\Contracts\Factory
     */
    protected $cookie;

    /**
     * The request instance.
     *
     * @var \Symfony\Component\HttpFoundation\Request
     */
    protected $request;

    /**
     * The number of minutes the session should be valid.
     *
     * @var int
     */
    protected $minutes;

    /**
     * Indicates whether the session should be expired when the browser closes.
     *
     * @var bool
     */
    protected $expireOnClose;

    /**
     * Create a new cookie driven handler instance.
     *
     * @param \Hybrid\Cookie\Contracts\QueueingFactory $cookie
     * @param int                                      $minutes
     * @param bool                                     $expireOnClose
     */
    public function __construct( CookieJar $cookie, $minutes, $expireOnClose = false ) {
        $this->cookie        = $cookie;
        $this->minutes       = $minutes;
        $this->expireOnClose = $expireOnClose;
    }

    /**
     * {@inheritDoc}
     *
     * @return bool
     */
    public function open( $savePath, $sessionName ): bool {
        return true;
    }

    /**
     * {@inheritDoc}
     *
     * @return bool
     */
    public function close(): bool {
        return true;
    }

    /**
     * {@inheritDoc}
     *
     * @return string|false
     */
    public function read( $sessionId ): string|false {
        $value = $this->request->cookies->get( $sessionId ) ?: '';

        if ( ! is_null( $decoded = json_decode( $value, true ) ) && is_array( $decoded ) &&
            isset( $decoded['expires'] ) && $this->currentTime() <= $decoded['expires'] ) {
            return $decoded['data'];
        }

        return '';
    }

    /**
     * {@inheritDoc}
     *
     * @return bool
     */
    public function write( $sessionId, $data ): bool {
        $this->cookie->queue( $sessionId, json_encode( [
            'data'    => $data,
            'expires' => $this->availableAt( $this->minutes * 60 ),
        ] ), $this->expireOnClose ? 0 : $this->minutes );

        return true;
    }

    /**
     * {@inheritDoc}
     *
     * @return bool
     */
    public function destroy( $sessionId ): bool {
        $this->cookie->queue( $this->cookie->forget( $sessionId ) );

        return true;
    }

    /**
     * {@inheritDoc}
     *
     * @return int
     */
    public function gc( $lifetime ): int {
        return 0;
    }

    /**
     * Set the request instance.
     *
     * @param \Symfony\Component\HttpFoundation\Request $request
     *
     * @return void
     */
    public function setRequest( Request $request ) {
        $this->request = $request;
    }
}
