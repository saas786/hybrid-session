<?php

namespace Hybrid\Session;

use function Hybrid\app;

if ( ! function_exists( __NAMESPACE__ . '\\session' ) ) {
    /**
     * Get / set the specified session value.
     *
     * If an array is passed as the key, we will assume you want to set an array of values.
     *
     * @param array<string, mixed>|string|null $key
     * @param mixed                            $default
     *
     * @return ($key is null ? \Hybrid\Session\SessionManager : ($key is string ? mixed : null))
     */
    function session( $key = null, $default = null ) {
        if ( is_null( $key ) ) {
            return app( 'session' );
        }

        if ( is_array( $key ) ) {
            return app( 'session' )->put( $key );
        }

        return app( 'session' )->get( $key, $default );
    }
}
