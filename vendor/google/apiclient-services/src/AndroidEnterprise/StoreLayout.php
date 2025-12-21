<?php


namespace Google\Service\AndroidEnterprise;

class StoreLayout extends \Google\Model
{
  public const STORE_LAYOUT_TYPE_unknown = 'unknown';
  public const STORE_LAYOUT_TYPE_basic = 'basic';
  public const STORE_LAYOUT_TYPE_custom = 'custom';
  
  public $homepageId;
  
  public $storeLayoutType;

  
  public function setHomepageId($homepageId)
  {
    $this->homepageId = $homepageId;
  }
  
  public function getHomepageId()
  {
    return $this->homepageId;
  }
  
  public function setStoreLayoutType($storeLayoutType)
  {
    $this->storeLayoutType = $storeLayoutType;
  }
  
  public function getStoreLayoutType()
  {
    return $this->storeLayoutType;
  }
}


class_alias(StoreLayout::class, 'Google_Service_AndroidEnterprise_StoreLayout');
