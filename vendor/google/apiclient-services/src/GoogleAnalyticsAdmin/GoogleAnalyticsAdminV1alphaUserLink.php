<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaUserLink extends \Google\Collection
{
  protected $collection_key = 'directRoles';
  
  public $directRoles;
  
  public $emailAddress;
  
  public $name;

  
  public function setDirectRoles($directRoles)
  {
    $this->directRoles = $directRoles;
  }
  
  public function getDirectRoles()
  {
    return $this->directRoles;
  }
  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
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


class_alias(GoogleAnalyticsAdminV1alphaUserLink::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaUserLink');
