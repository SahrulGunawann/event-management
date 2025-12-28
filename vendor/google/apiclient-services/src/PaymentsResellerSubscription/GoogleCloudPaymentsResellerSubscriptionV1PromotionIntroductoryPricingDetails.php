<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1PromotionIntroductoryPricingDetails extends \Google\Collection
{
  protected $collection_key = 'introductoryPricingSpecs';
  protected $introductoryPricingSpecsType = GoogleCloudPaymentsResellerSubscriptionV1PromotionIntroductoryPricingDetailsIntroductoryPricingSpec::class;
  protected $introductoryPricingSpecsDataType = 'array';

  
  public function setIntroductoryPricingSpecs($introductoryPricingSpecs)
  {
    $this->introductoryPricingSpecs = $introductoryPricingSpecs;
  }
  
  public function getIntroductoryPricingSpecs()
  {
    return $this->introductoryPricingSpecs;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1PromotionIntroductoryPricingDetails::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1PromotionIntroductoryPricingDetails');
