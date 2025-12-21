<?php


namespace Google\Auth;


interface SignBlobInterface extends FetchAuthTokenInterface
{
    
    public function signBlob($stringToSign, $forceOpenssl = false);

    
    public function getClientName(?callable $httpHandler = null);
}
