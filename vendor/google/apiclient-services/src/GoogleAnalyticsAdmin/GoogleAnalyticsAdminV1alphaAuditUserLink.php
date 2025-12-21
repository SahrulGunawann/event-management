<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAuditUserLink extends \Google\Collection
{
  protected $collection_key = 'effectiveRoles';
  
  public $directRoles;
  
  public $effectiveRoles;
  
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
  
  public function setEffectiveRoles($effectiveRoles)
  {
    $this->effectiveRoles = $effectiveRoles;
  }
  
  public function getEffectiveRoles()
  {
    return $this->effectiveRoles;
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


class_alias(GoogleAnalyticsAdminV1alphaAuditUserLink::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAuditUserLink');
