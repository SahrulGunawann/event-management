<?php


namespace Google\Service\AndroidEnterprise;

class ProductPermission extends \Google\Model
{
  
  public const STATE_required = 'required';
  
  public const STATE_accepted = 'accepted';
  
  public $permissionId;
  
  public $state;

  
  public function setPermissionId($permissionId)
  {
    $this->permissionId = $permissionId;
  }
  
  public function getPermissionId()
  {
    return $this->permissionId;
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


class_alias(ProductPermission::class, 'Google_Service_AndroidEnterprise_ProductPermission');
