<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesProductBiddingCategoryConstant extends \Google\Model
{
  
  public const LEVEL_UNSPECIFIED = 'UNSPECIFIED';
  
  public const LEVEL_UNKNOWN = 'UNKNOWN';
  
  public const LEVEL_LEVEL1 = 'LEVEL1';
  
  public const LEVEL_LEVEL2 = 'LEVEL2';
  
  public const LEVEL_LEVEL3 = 'LEVEL3';
  
  public const LEVEL_LEVEL4 = 'LEVEL4';
  
  public const LEVEL_LEVEL5 = 'LEVEL5';
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ACTIVE = 'ACTIVE';
  
  public const STATUS_OBSOLETE = 'OBSOLETE';
  
  public $countryCode;
  
  public $id;
  
  public $languageCode;
  
  public $level;
  
  public $localizedName;
  
  public $productBiddingCategoryConstantParent;
  
  public $resourceName;
  
  public $status;

  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLevel($level)
  {
    $this->level = $level;
  }
  
  public function getLevel()
  {
    return $this->level;
  }
  
  public function setLocalizedName($localizedName)
  {
    $this->localizedName = $localizedName;
  }
  
  public function getLocalizedName()
  {
    return $this->localizedName;
  }
  
  public function setProductBiddingCategoryConstantParent($productBiddingCategoryConstantParent)
  {
    $this->productBiddingCategoryConstantParent = $productBiddingCategoryConstantParent;
  }
  
  public function getProductBiddingCategoryConstantParent()
  {
    return $this->productBiddingCategoryConstantParent;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesProductBiddingCategoryConstant::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesProductBiddingCategoryConstant');
