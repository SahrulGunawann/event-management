<?php


namespace Google\Service\Merchant;

class MerchantReviewItemLevelIssue extends \Google\Model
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
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_NOT_IMPACTED = 'NOT_IMPACTED';
  
  public const SEVERITY_DISAPPROVED = 'DISAPPROVED';
  
  public $attribute;
  
  public $code;
  
  public $description;
  
  public $detail;
  
  public $documentation;
  
  public $reportingContext;
  
  public $resolution;
  
  public $severity;

  
  public function setAttribute($attribute)
  {
    $this->attribute = $attribute;
  }
  
  public function getAttribute()
  {
    return $this->attribute;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDetail($detail)
  {
    $this->detail = $detail;
  }
  
  public function getDetail()
  {
    return $this->detail;
  }
  
  public function setDocumentation($documentation)
  {
    $this->documentation = $documentation;
  }
  
  public function getDocumentation()
  {
    return $this->documentation;
  }
  
  public function setReportingContext($reportingContext)
  {
    $this->reportingContext = $reportingContext;
  }
  
  public function getReportingContext()
  {
    return $this->reportingContext;
  }
  
  public function setResolution($resolution)
  {
    $this->resolution = $resolution;
  }
  
  public function getResolution()
  {
    return $this->resolution;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(MerchantReviewItemLevelIssue::class, 'Google_Service_Merchant_MerchantReviewItemLevelIssue');
