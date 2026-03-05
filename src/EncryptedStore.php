<?php

namespace Hybrid\Session;

use Hybrid\Encryption\Contracts\DecryptException;
use Hybrid\Encryption\Contracts\Encrypter as EncrypterContract;
use SessionHandlerInterface;

class EncryptedStore extends Store {
    /**
     * The encrypter instance.
     *
     * @var \Hybrid\Encryption\Contracts\Encrypter
     */
    protected $encrypter;

    /**
     * Create a new session instance.
     *
     * @param string                                 $name
     * @param \SessionHandlerInterface               $handler
     * @param \Hybrid\Encryption\Contracts\Encrypter $encrypter
     * @param string|null                            $id
     * @param string                                 $serialization
     */
    public function __construct(
        $name,
        SessionHandlerInterface $handler,
        EncrypterContract $encrypter,
        $id = null,
        $serialization = 'php'
    ) {
        $this->encrypter = $encrypter;

        parent::__construct( $name, $handler, $id, $serialization );
    }

    /**
     * Prepare the raw string data from the session for unserialization.
     *
     * @param string $data
     *
     * @return string
     */
    protected function prepareForUnserialize( $data ) {
        try {
            return $this->encrypter->decrypt( $data );
        } catch ( DecryptException ) {
            return 'json' === $this->serialization ? json_encode( [] ) : serialize( [] );
        }
    }

    /**
     * Prepare the serialized session data for storage.
     *
     * @param string $data
     *
     * @return string
     */
    protected function prepareForStorage( $data ) {
        return $this->encrypter->encrypt( $data );
    }

    /**
     * Get the encrypter instance.
     *
     * @return \Hybrid\Encryption\Contracts\Encrypter
     */
    public function getEncrypter() {
        return $this->encrypter;
    }
}
