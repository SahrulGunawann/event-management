<?php


namespace Google\Service\Merchant;

class ProductChange extends \Google\Model
{
  
  public const REPORTING_CONTEXT_REPORTING_CONTEXT_ENUM_UNSPECIFIED = 'REPORTING_CONTEXT_ENUM_UNSPECIFIED';
  
  public const REPORTING_CONTEXT_SHOPPING_ADS = 'SHOPPING_ADS';
  
  public const REPORTING_CONTEXT_DISCOVERY_ADS = 'DISCOVERY_ADS';
  
  public const REPORTING_CONTEXT_DEMAND_GEN_ADS = 'DEMAND_GEN_ADS';
  
  public const REPORTING_CONTEXT_DEMAND_GEN_ADS_DISCOVER_SURFACE = 'DEMAND_GEN_ADS_DISCOVER_SURFACE';
  
  public const REPORTING_CONTEXT_VIDEO_ADS = 'VIDEO_ADS';
  
  public const REPORTING_CONTEXT_DISPLAY_ADS = 'DISPLAY_ADS';
  
  public const REPORTING_CONTEXT_LOCAL_INVENTORY_ADS = 'LOCAL_INVENTORY_ADS';
  
  public const REPORTING_CONTEXT_VEHICLE_INVENTORY_ADS = 'VEHICLE_INVENTORY_ADS';
  
  public const REPORTING_CONTEXT_FREE_LISTINGS = 'FREE_LISTINGS';
  
  public const REPORTING_CONTEXT_FREE_LOCAL_LISTINGS = 'FREE_LOCAL_LISTINGS';
  
  public const REPORTING_CONTEXT_FREE_LOCAL_VEHICLE_LISTINGS = 'FREE_LOCAL_VEHICLE_LISTINGS';
  
  public const REPORTING_CONTEXT_YOUTUBE_AFFILIATE = 'YOUTUBE_AFFILIATE';
  
  public const REPORTING_CONTEXT_YOUTUBE_SHOPPING = 'YOUTUBE_SHOPPING';
  
  public const REPORTING_CONTEXT_CLOUD_RETAIL = 'CLOUD_RETAIL';
  
  public const REPORTING_CONTEXT_LOCAL_CLOUD_RETAIL = 'LOCAL_CLOUD_RETAIL';
  
  public const REPORTING_CONTEXT_PRODUCT_REVIEWS = 'PRODUCT_REVIEWS';
  
  public const REPORTING_CONTEXT_MERCHANT_REVIEWS = 'MERCHANT_REVIEWS';
  
  public const REPORTING_CONTEXT_YOUTUBE_CHECKOUT = 'YOUTUBE_CHECKOUT';
  
  public $newValue;
  
  public $oldValue;
  
  public $regionCode;
  
  public $reportingContext;

  
  public function setNewValue($newValue)
  {
    $this->newValue = $newValue;
  }
  
  public function getNewValue()
  {
    return $this->newValue;
  }
  
  public function setOldValue($oldValue)
  {
    $this->oldValue = $oldValue;
  }
  
  public function getOldValue()
  {
    return $this->oldValue;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setReportingContext($reportingContext)
  {
    $this->reportingContext = $reportingContext;
  }
  
  public function getReportingContext()
  {
    return $this->reportingContext;
  }
}


class_alias(ProductChange::class, 'Google_Service_Merchant_ProductChange');
