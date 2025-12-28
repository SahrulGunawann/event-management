<?php


namespace Google\Auth;


interface GetUniverseDomainInterface
{
    const DEFAULT_UNIVERSE_DOMAIN = 'googleapis.com';

    
    public function getUniverseDomain(): string;
}
