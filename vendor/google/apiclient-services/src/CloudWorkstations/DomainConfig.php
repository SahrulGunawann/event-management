<?php


namespace Google\Service\CloudWorkstations;

class DomainConfig extends \Google\Model
{
  
  public $domain;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
}


class_alias(DomainConfig::class, 'Google_Service_CloudWorkstations_DomainConfig');
