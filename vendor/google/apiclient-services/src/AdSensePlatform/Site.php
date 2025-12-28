<?php


namespace Google\Service\AdSensePlatform;

class Site extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_REQUIRES_REVIEW = 'REQUIRES_REVIEW';
  
  public const STATE_GETTING_READY = 'GETTING_READY';
  
  public const STATE_READY = 'READY';
  
  public const STATE_NEEDS_ATTENTION = 'NEEDS_ATTENTION';
  
  public $domain;
  
  public $name;
  
  public $state;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(Site::class, 'Google_Service_AdSensePlatform_Site');
