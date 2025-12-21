<?php


namespace Google\Service\AndroidEnterprise;

class ProductPermissions extends \Google\Collection
{
  protected $collection_key = 'permission';
  protected $permissionType = ProductPermission::class;
  protected $permissionDataType = 'array';
  
  public $productId;

  
  public function setPermission($permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
}


class_alias(ProductPermissions::class, 'Google_Service_AndroidEnterprise_ProductPermissions');
