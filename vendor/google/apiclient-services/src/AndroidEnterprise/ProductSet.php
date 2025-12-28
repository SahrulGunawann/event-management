<?php


namespace Google\Service\AndroidEnterprise;

class ProductSet extends \Google\Collection
{
  
  public const PRODUCT_SET_BEHAVIOR_unknown = 'unknown';
  
  public const PRODUCT_SET_BEHAVIOR_whitelist = 'whitelist';
  
  public const PRODUCT_SET_BEHAVIOR_includeAll = 'includeAll';
  
  public const PRODUCT_SET_BEHAVIOR_allApproved = 'allApproved';
  protected $collection_key = 'productVisibility';
  
  public $productId;
  
  public $productSetBehavior;
  protected $productVisibilityType = ProductVisibility::class;
  protected $productVisibilityDataType = 'array';

  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setProductSetBehavior($productSetBehavior)
  {
    $this->productSetBehavior = $productSetBehavior;
  }
  
  public function getProductSetBehavior()
  {
    return $this->productSetBehavior;
  }
  
  public function setProductVisibility($productVisibility)
  {
    $this->productVisibility = $productVisibility;
  }
  
  public function getProductVisibility()
  {
    return $this->productVisibility;
  }
}


class_alias(ProductSet::class, 'Google_Service_AndroidEnterprise_ProductSet');
