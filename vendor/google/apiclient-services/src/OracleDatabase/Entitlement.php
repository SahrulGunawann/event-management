<?php


namespace Google\Service\OracleDatabase;

class Entitlement extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACCOUNT_NOT_LINKED = 'ACCOUNT_NOT_LINKED';
  
  public const STATE_ACCOUNT_NOT_ACTIVE = 'ACCOUNT_NOT_ACTIVE';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_ACCOUNT_SUSPENDED = 'ACCOUNT_SUSPENDED';
  
  public const STATE_NOT_APPROVED_IN_PRIVATE_MARKETPLACE = 'NOT_APPROVED_IN_PRIVATE_MARKETPLACE';
  protected $cloudAccountDetailsType = CloudAccountDetails::class;
  protected $cloudAccountDetailsDataType = '';
  
  public $entitlementId;
  
  public $name;
  
  public $state;

  
  public function setCloudAccountDetails(CloudAccountDetails $cloudAccountDetails)
  {
    $this->cloudAccountDetails = $cloudAccountDetails;
  }
  
  public function getCloudAccountDetails()
  {
    return $this->cloudAccountDetails;
  }
  
  public function setEntitlementId($entitlementId)
  {
    $this->entitlementId = $entitlementId;
  }
  
  public function getEntitlementId()
  {
    return $this->entitlementId;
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


class_alias(Entitlement::class, 'Google_Service_OracleDatabase_Entitlement');
