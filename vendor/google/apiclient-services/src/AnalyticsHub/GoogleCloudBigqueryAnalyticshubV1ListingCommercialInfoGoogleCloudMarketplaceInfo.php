<?php


namespace Google\Service\AnalyticsHub;

class GoogleCloudBigqueryAnalyticshubV1ListingCommercialInfoGoogleCloudMarketplaceInfo extends \Google\Model
{
  
  public const COMMERCIAL_STATE_COMMERCIAL_STATE_UNSPECIFIED = 'COMMERCIAL_STATE_UNSPECIFIED';
  
  public const COMMERCIAL_STATE_ONBOARDING = 'ONBOARDING';
  
  public const COMMERCIAL_STATE_ACTIVE = 'ACTIVE';
  
  public $commercialState;
  
  public $service;

  
  public function setCommercialState($commercialState)
  {
    $this->commercialState = $commercialState;
  }
  
  public function getCommercialState()
  {
    return $this->commercialState;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(GoogleCloudBigqueryAnalyticshubV1ListingCommercialInfoGoogleCloudMarketplaceInfo::class, 'Google_Service_AnalyticsHub_GoogleCloudBigqueryAnalyticshubV1ListingCommercialInfoGoogleCloudMarketplaceInfo');
