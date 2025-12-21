<?php


namespace Google\Service\CloudIAP;

class AllowedDomainsSettings extends \Google\Collection
{
  protected $collection_key = 'domains';
  
  public $domains;
  
  public $enable;

  
  public function setDomains($domains)
  {
    $this->domains = $domains;
  }
  
  public function getDomains()
  {
    return $this->domains;
  }
  
  public function setEnable($enable)
  {
    $this->enable = $enable;
  }
  
  public function getEnable()
  {
    return $this->enable;
  }
}


class_alias(AllowedDomainsSettings::class, 'Google_Service_CloudIAP_AllowedDomainsSettings');
