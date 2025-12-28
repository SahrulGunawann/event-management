<?php


namespace Google\Service\PaymentsResellerSubscription;

class PromotionIntroductoryPricingDetails extends \Google\Collection
{
  protected $collection_key = 'introductoryPricingSpecs';
  protected $introductoryPricingSpecsType = PromotionIntroductoryPricingDetailsIntroductoryPricingSpec::class;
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


class_alias(PromotionIntroductoryPricingDetails::class, 'Google_Service_PaymentsResellerSubscription_PromotionIntroductoryPricingDetails');
