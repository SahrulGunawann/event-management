<?php


namespace Google\Service\Playcustomapp;

class Organization extends \Google\Model
{
  
  public $organizationId;
  
  public $organizationName;

  
  public function setOrganizationId($organizationId)
  {
    $this->organizationId = $organizationId;
  }
  
  public function getOrganizationId()
  {
    return $this->organizationId;
  }
  
  public function setOrganizationName($organizationName)
  {
    $this->organizationName = $organizationName;
  }
  
  public function getOrganizationName()
  {
    return $this->organizationName;
  }
}


class_alias(Organization::class, 'Google_Service_Playcustomapp_Organization');
