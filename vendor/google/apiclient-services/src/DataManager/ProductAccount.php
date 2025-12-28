<?php


namespace Google\Service\DataManager;

class ProductAccount extends \Google\Model
{
  
  public const ACCOUNT_TYPE_ACCOUNT_TYPE_UNSPECIFIED = 'ACCOUNT_TYPE_UNSPECIFIED';
  
  public const ACCOUNT_TYPE_GOOGLE_ADS = 'GOOGLE_ADS';
  
  public const ACCOUNT_TYPE_DISPLAY_VIDEO_PARTNER = 'DISPLAY_VIDEO_PARTNER';
  
  public const ACCOUNT_TYPE_DISPLAY_VIDEO_ADVERTISER = 'DISPLAY_VIDEO_ADVERTISER';
  
  public const ACCOUNT_TYPE_DATA_PARTNER = 'DATA_PARTNER';
  
  public const ACCOUNT_TYPE_GOOGLE_ANALYTICS_PROPERTY = 'GOOGLE_ANALYTICS_PROPERTY';
  
  public const PRODUCT_PRODUCT_UNSPECIFIED = 'PRODUCT_UNSPECIFIED';
  
  public const PRODUCT_GOOGLE_ADS = 'GOOGLE_ADS';
  
  public const PRODUCT_DISPLAY_VIDEO_PARTNER = 'DISPLAY_VIDEO_PARTNER';
  
  public const PRODUCT_DISPLAY_VIDEO_ADVERTISER = 'DISPLAY_VIDEO_ADVERTISER';
  
  public const PRODUCT_DATA_PARTNER = 'DATA_PARTNER';
  
  public $accountId;
  
  public $accountType;
  
  public $product;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAccountType($accountType)
  {
    $this->accountType = $accountType;
  }
  
  public function getAccountType()
  {
    return $this->accountType;
  }
  
  public function setProduct($product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
}


class_alias(ProductAccount::class, 'Google_Service_DataManager_ProductAccount');
