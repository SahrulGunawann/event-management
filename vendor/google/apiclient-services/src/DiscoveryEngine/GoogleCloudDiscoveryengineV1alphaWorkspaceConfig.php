<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaWorkspaceConfig extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_GOOGLE_DRIVE = 'GOOGLE_DRIVE';
  
  public const TYPE_GOOGLE_MAIL = 'GOOGLE_MAIL';
  
  public const TYPE_GOOGLE_SITES = 'GOOGLE_SITES';
  
  public const TYPE_GOOGLE_CALENDAR = 'GOOGLE_CALENDAR';
  
  public const TYPE_GOOGLE_CHAT = 'GOOGLE_CHAT';
  
  public const TYPE_GOOGLE_GROUPS = 'GOOGLE_GROUPS';
  
  public const TYPE_GOOGLE_KEEP = 'GOOGLE_KEEP';
  
  public const TYPE_GOOGLE_PEOPLE = 'GOOGLE_PEOPLE';
  
  public $dasherCustomerId;
  
  public $superAdminEmailAddress;
  
  public $superAdminServiceAccount;
  
  public $type;

  
  public function setDasherCustomerId($dasherCustomerId)
  {
    $this->dasherCustomerId = $dasherCustomerId;
  }
  
  public function getDasherCustomerId()
  {
    return $this->dasherCustomerId;
  }
  
  public function setSuperAdminEmailAddress($superAdminEmailAddress)
  {
    $this->superAdminEmailAddress = $superAdminEmailAddress;
  }
  
  public function getSuperAdminEmailAddress()
  {
    return $this->superAdminEmailAddress;
  }
  
  public function setSuperAdminServiceAccount($superAdminServiceAccount)
  {
    $this->superAdminServiceAccount = $superAdminServiceAccount;
  }
  
  public function getSuperAdminServiceAccount()
  {
    return $this->superAdminServiceAccount;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaWorkspaceConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaWorkspaceConfig');
