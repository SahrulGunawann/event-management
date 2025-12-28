<?php


namespace Google\Service\CloudCommercePartnerProcurementService;

class ApproveEntitlementRequest extends \Google\Model
{
  
  public $entitlementMigrated;
  
  public $properties;

  
  public function setEntitlementMigrated($entitlementMigrated)
  {
    $this->entitlementMigrated = $entitlementMigrated;
  }
  
  public function getEntitlementMigrated()
  {
    return $this->entitlementMigrated;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(ApproveEntitlementRequest::class, 'Google_Service_CloudCommercePartnerProcurementService_ApproveEntitlementRequest');
