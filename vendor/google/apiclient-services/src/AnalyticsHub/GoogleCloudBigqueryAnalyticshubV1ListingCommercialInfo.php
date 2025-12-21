<?php


namespace Google\Service\AnalyticsHub;

class GoogleCloudBigqueryAnalyticshubV1ListingCommercialInfo extends \Google\Model
{
  protected $cloudMarketplaceType = GoogleCloudBigqueryAnalyticshubV1ListingCommercialInfoGoogleCloudMarketplaceInfo::class;
  protected $cloudMarketplaceDataType = '';

  
  public function setCloudMarketplace(GoogleCloudBigqueryAnalyticshubV1ListingCommercialInfoGoogleCloudMarketplaceInfo $cloudMarketplace)
  {
    $this->cloudMarketplace = $cloudMarketplace;
  }
  
  public function getCloudMarketplace()
  {
    return $this->cloudMarketplace;
  }
}


class_alias(GoogleCloudBigqueryAnalyticshubV1ListingCommercialInfo::class, 'Google_Service_AnalyticsHub_GoogleCloudBigqueryAnalyticshubV1ListingCommercialInfo');
