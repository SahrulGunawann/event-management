<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesConversionTrackingSetting extends \Google\Model
{
  
  public const CONVERSION_TRACKING_STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const CONVERSION_TRACKING_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const CONVERSION_TRACKING_STATUS_NOT_CONVERSION_TRACKED = 'NOT_CONVERSION_TRACKED';
  
  public const CONVERSION_TRACKING_STATUS_CONVERSION_TRACKING_MANAGED_BY_SELF = 'CONVERSION_TRACKING_MANAGED_BY_SELF';
  
  public const CONVERSION_TRACKING_STATUS_CONVERSION_TRACKING_MANAGED_BY_THIS_MANAGER = 'CONVERSION_TRACKING_MANAGED_BY_THIS_MANAGER';
  
  public const CONVERSION_TRACKING_STATUS_CONVERSION_TRACKING_MANAGED_BY_ANOTHER_MANAGER = 'CONVERSION_TRACKING_MANAGED_BY_ANOTHER_MANAGER';
  
  public $acceptedCustomerDataTerms;
  
  public $conversionTrackingId;
  
  public $conversionTrackingStatus;
  
  public $crossAccountConversionTrackingId;
  
  public $enhancedConversionsForLeadsEnabled;
  
  public $googleAdsConversionCustomer;
  
  public $googleAdsCrossAccountConversionTrackingId;

  
  public function setAcceptedCustomerDataTerms($acceptedCustomerDataTerms)
  {
    $this->acceptedCustomerDataTerms = $acceptedCustomerDataTerms;
  }
  
  public function getAcceptedCustomerDataTerms()
  {
    return $this->acceptedCustomerDataTerms;
  }
  
  public function setConversionTrackingId($conversionTrackingId)
  {
    $this->conversionTrackingId = $conversionTrackingId;
  }
  
  public function getConversionTrackingId()
  {
    return $this->conversionTrackingId;
  }
  
  public function setConversionTrackingStatus($conversionTrackingStatus)
  {
    $this->conversionTrackingStatus = $conversionTrackingStatus;
  }
  
  public function getConversionTrackingStatus()
  {
    return $this->conversionTrackingStatus;
  }
  
  public function setCrossAccountConversionTrackingId($crossAccountConversionTrackingId)
  {
    $this->crossAccountConversionTrackingId = $crossAccountConversionTrackingId;
  }
  
  public function getCrossAccountConversionTrackingId()
  {
    return $this->crossAccountConversionTrackingId;
  }
  
  public function setEnhancedConversionsForLeadsEnabled($enhancedConversionsForLeadsEnabled)
  {
    $this->enhancedConversionsForLeadsEnabled = $enhancedConversionsForLeadsEnabled;
  }
  
  public function getEnhancedConversionsForLeadsEnabled()
  {
    return $this->enhancedConversionsForLeadsEnabled;
  }
  
  public function setGoogleAdsConversionCustomer($googleAdsConversionCustomer)
  {
    $this->googleAdsConversionCustomer = $googleAdsConversionCustomer;
  }
  
  public function getGoogleAdsConversionCustomer()
  {
    return $this->googleAdsConversionCustomer;
  }
  
  public function setGoogleAdsCrossAccountConversionTrackingId($googleAdsCrossAccountConversionTrackingId)
  {
    $this->googleAdsCrossAccountConversionTrackingId = $googleAdsCrossAccountConversionTrackingId;
  }
  
  public function getGoogleAdsCrossAccountConversionTrackingId()
  {
    return $this->googleAdsCrossAccountConversionTrackingId;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesConversionTrackingSetting::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesConversionTrackingSetting');
