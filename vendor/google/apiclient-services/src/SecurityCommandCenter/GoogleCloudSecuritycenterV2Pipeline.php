<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Pipeline extends \Google\Model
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


class_alias(GoogleCloudSecuritycenterV2Pipeline::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Pipeline');
