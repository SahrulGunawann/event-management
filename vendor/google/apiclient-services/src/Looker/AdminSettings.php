<?php


namespace Google\Service\Looker;

class AdminSettings extends \Google\Collection
{
  protected $collection_key = 'allowedEmailDomains';
  
  public $allowedEmailDomains;

  
  public function setAllowedEmailDomains($allowedEmailDomains)
  {
    $this->allowedEmailDomains = $allowedEmailDomains;
  }
  
  public function getAllowedEmailDomains()
  {
    return $this->allowedEmailDomains;
  }
}


class_alias(AdminSettings::class, 'Google_Service_Looker_AdminSettings');
