<?php


namespace Google\Service\GoogleMarketingPlatformAdminAPI;

class Organization extends \Google\Model
{
  
  public $displayName;
  
  public $name;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Organization::class, 'Google_Service_GoogleMarketingPlatformAdminAPI_Organization');
