<?php


namespace Google\Service\AndroidEnterprise;

class NewPermissionsEvent extends \Google\Collection
{
  protected $collection_key = 'requestedPermissions';
  
  public $approvedPermissions;
  
  public $productId;
  
  public $requestedPermissions;

  
  public function setApprovedPermissions($approvedPermissions)
  {
    $this->approvedPermissions = $approvedPermissions;
  }
  
  public function getApprovedPermissions()
  {
    return $this->approvedPermissions;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setRequestedPermissions($requestedPermissions)
  {
    $this->requestedPermissions = $requestedPermissions;
  }
  
  public function getRequestedPermissions()
  {
    return $this->requestedPermissions;
  }
}


class_alias(NewPermissionsEvent::class, 'Google_Service_AndroidEnterprise_NewPermissionsEvent');
