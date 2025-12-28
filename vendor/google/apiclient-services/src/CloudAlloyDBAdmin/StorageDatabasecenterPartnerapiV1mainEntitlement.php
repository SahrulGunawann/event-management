<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StorageDatabasecenterPartnerapiV1mainEntitlement extends \Google\Model
{
  public const ENTITLEMENT_STATE_ENTITLEMENT_STATE_UNSPECIFIED = 'ENTITLEMENT_STATE_UNSPECIFIED';
  
  public const ENTITLEMENT_STATE_ENTITLED = 'ENTITLED';
  
  public const ENTITLEMENT_STATE_REVOKED = 'REVOKED';
  
  public const TYPE_ENTITLEMENT_TYPE_UNSPECIFIED = 'ENTITLEMENT_TYPE_UNSPECIFIED';
  
  public const TYPE_GEMINI = 'GEMINI';
  
  public const TYPE_NATIVE = 'NATIVE';
  
  public const TYPE_GCA_STANDARD = 'GCA_STANDARD';
  
  public $entitlementState;
  
  public $type;

  
  public function setEntitlementState($entitlementState)
  {
    $this->entitlementState = $entitlementState;
  }
  
  public function getEntitlementState()
  {
    return $this->entitlementState;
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


class_alias(StorageDatabasecenterPartnerapiV1mainEntitlement::class, 'Google_Service_CloudAlloyDBAdmin_StorageDatabasecenterPartnerapiV1mainEntitlement');
