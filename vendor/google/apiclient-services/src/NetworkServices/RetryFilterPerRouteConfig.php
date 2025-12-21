<?php


namespace Google\Service\NetworkServices;

class RetryFilterPerRouteConfig extends \Google\Model
{
  
  public $cryptoKeyName;

  
  public function setCryptoKeyName($cryptoKeyName)
  {
    $this->cryptoKeyName = $cryptoKeyName;
  }
  
  public function getCryptoKeyName()
  {
    return $this->cryptoKeyName;
  }
}


class_alias(RetryFilterPerRouteConfig::class, 'Google_Service_NetworkServices_RetryFilterPerRouteConfig');
