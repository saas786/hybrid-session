<?php

namespace Hybrid\Session;

use SessionHandlerInterface;

class NullSessionHandler implements SessionHandlerInterface {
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
     * @return string
     */
    public function read( $sessionId ): string {
        return '';
    }

    /**
     * {@inheritDoc}
     *
     * @return bool
     */
    public function write( $sessionId, $data ): bool {
        return true;
    }

    /**
     * {@inheritDoc}
     *
     * @return bool
     */
    public function destroy( $sessionId ): bool {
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
}
