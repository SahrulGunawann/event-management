<?php


namespace Google\Service\Looker;

class CustomDomain extends \Google\Model
{
  
  public const STATE_CUSTOM_DOMAIN_STATE_UNSPECIFIED = 'CUSTOM_DOMAIN_STATE_UNSPECIFIED';
  
  public const STATE_UNVERIFIED = 'UNVERIFIED';
  
  public const STATE_VERIFIED = 'VERIFIED';
  
  public const STATE_MODIFYING = 'MODIFYING';
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_UNAVAILABLE = 'UNAVAILABLE';
  
  public const STATE_UNKNOWN = 'UNKNOWN';
  
  public $domain;
  
  public $state;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(CustomDomain::class, 'Google_Service_Looker_CustomDomain');
