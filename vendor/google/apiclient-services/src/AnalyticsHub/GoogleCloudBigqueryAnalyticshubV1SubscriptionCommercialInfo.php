<?php


namespace Google\Service\AnalyticsHub;

class GoogleCloudBigqueryAnalyticshubV1SubscriptionCommercialInfo extends \Google\Model
{
  protected $cloudMarketplaceType = GoogleCloudBigqueryAnalyticshubV1SubscriptionCommercialInfoGoogleCloudMarketplaceInfo::class;
  protected $cloudMarketplaceDataType = '';

  
  public function setCloudMarketplace(GoogleCloudBigqueryAnalyticshubV1SubscriptionCommercialInfoGoogleCloudMarketplaceInfo $cloudMarketplace)
  {
    $this->cloudMarketplace = $cloudMarketplace;
  }
  
  public function getCloudMarketplace()
  {
    return $this->cloudMarketplace;
  }
}


class_alias(GoogleCloudBigqueryAnalyticshubV1SubscriptionCommercialInfo::class, 'Google_Service_AnalyticsHub_GoogleCloudBigqueryAnalyticshubV1SubscriptionCommercialInfo');
