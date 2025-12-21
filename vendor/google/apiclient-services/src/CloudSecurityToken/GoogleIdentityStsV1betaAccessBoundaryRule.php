<?php


namespace Google\Service\CloudSecurityToken;

class GoogleIdentityStsV1betaAccessBoundaryRule extends \Google\Collection
{
  protected $collection_key = 'availablePermissions';
  protected $availabilityConditionType = GoogleTypeExpr::class;
  protected $availabilityConditionDataType = '';
  
  public $availablePermissions;
  
  public $availableResource;

  
  public function setAvailabilityCondition(GoogleTypeExpr $availabilityCondition)
  {
    $this->availabilityCondition = $availabilityCondition;
  }
  
  public function getAvailabilityCondition()
  {
    return $this->availabilityCondition;
  }
  
  public function setAvailablePermissions($availablePermissions)
  {
    $this->availablePermissions = $availablePermissions;
  }
  
  public function getAvailablePermissions()
  {
    return $this->availablePermissions;
  }
  
  public function setAvailableResource($availableResource)
  {
    $this->availableResource = $availableResource;
  }
  
  public function getAvailableResource()
  {
    return $this->availableResource;
  }
}


class_alias(GoogleIdentityStsV1betaAccessBoundaryRule::class, 'Google_Service_CloudSecurityToken_GoogleIdentityStsV1betaAccessBoundaryRule');
