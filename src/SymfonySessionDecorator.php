<?php

namespace Hybrid\Session;

use BadMethodCallException;
use Hybrid\Session\Contracts\Session;
use Symfony\Component\HttpFoundation\Session\SessionBagInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpFoundation\Session\Storage\MetadataBag;

class SymfonySessionDecorator implements SessionInterface {
    /**
     * The underlying Hybrid Core session store.
     *
     * @var \Hybrid\Session\Contracts\Session
     */
    public readonly Session $store;

    /**
     * Create a new session decorator.
     *
     * @param \Hybrid\Session\Contracts\Session $store
     */
    public function __construct( Session $store ) {
        $this->store = $store;
    }

    /**
     * {@inheritDoc}
     */
    public function start(): bool {
        return $this->store->start();
    }

    /**
     * {@inheritDoc}
     */
    public function getId(): string {
        return $this->store->getId();
    }

    /**
     * {@inheritDoc}
     */
    public function setId( string $id ): void {
        $this->store->setId( $id );
    }

    /**
     * {@inheritDoc}
     */
    public function getName(): string {
        return $this->store->getName();
    }

    /**
     * {@inheritDoc}
     */
    public function setName( string $name ): void {
        $this->store->setName( $name );
    }

    /**
     * {@inheritDoc}
     */
    public function invalidate( ?int $lifetime = null ): bool {
        $this->store->invalidate();

        return true;
    }

    /**
     * {@inheritDoc}
     */
    public function migrate( bool $destroy = false, ?int $lifetime = null ): bool {
        $this->store->migrate( $destroy );

        return true;
    }

    /**
     * {@inheritDoc}
     */
    public function save(): void {
        $this->store->save();
    }

    /**
     * {@inheritDoc}
     */
    public function has( string $name ): bool {
        return $this->store->has( $name );
    }

    /**
     * {@inheritDoc}
     */
    public function get( string $name, mixed $default = null ): mixed {
        return $this->store->get( $name, $default );
    }

    /**
     * {@inheritDoc}
     */
    public function set( string $name, mixed $value ): void {
        $this->store->put( $name, $value );
    }

    /**
     * {@inheritDoc}
     */
    public function all(): array {
        return $this->store->all();
    }

    /**
     * {@inheritDoc}
     */
    public function replace( array $attributes ): void {
        $this->store->replace( $attributes );
    }

    /**
     * {@inheritDoc}
     */
    public function remove( string $name ): mixed {
        return $this->store->remove( $name );
    }

    /**
     * {@inheritDoc}
     */
    public function clear(): void {
        $this->store->flush();
    }

    /**
     * {@inheritDoc}
     */
    public function isStarted(): bool {
        return $this->store->isStarted();
    }

    /**
     * {@inheritDoc}
     *
     * @throws \BadMethodCallException
     */
    public function registerBag( SessionBagInterface $bag ): void {
        throw new BadMethodCallException( 'Method not implemented by Hybrid Core.' );
    }

    /**
     * {@inheritDoc}
     *
     * @throws \BadMethodCallException
     */
    public function getBag( string $name ): SessionBagInterface {
        throw new BadMethodCallException( 'Method not implemented by Hybrid Core.' );
    }

    /**
     * {@inheritDoc}
     *
     * @throws \BadMethodCallException
     */
    public function getMetadataBag(): MetadataBag {
        throw new BadMethodCallException( 'Method not implemented by Hybrid Core.' );
    }
}
