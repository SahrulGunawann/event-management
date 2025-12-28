<?php


namespace Google\Service\PaymentsResellerSubscription;

class SubscriptionPromotionSpec extends \Google\Model
{
  
  public const TYPE_PROMOTION_TYPE_UNSPECIFIED = 'PROMOTION_TYPE_UNSPECIFIED';
  
  public const TYPE_PROMOTION_TYPE_FREE_TRIAL = 'PROMOTION_TYPE_FREE_TRIAL';
  
  public const TYPE_PROMOTION_TYPE_INTRODUCTORY_PRICING = 'PROMOTION_TYPE_INTRODUCTORY_PRICING';
  protected $freeTrialDurationType = Duration::class;
  protected $freeTrialDurationDataType = '';
  protected $introductoryPricingDetailsType = PromotionIntroductoryPricingDetails::class;
  protected $introductoryPricingDetailsDataType = '';
  
  public $promotion;
  
  public $type;

  
  public function setFreeTrialDuration(Duration $freeTrialDuration)
  {
    $this->freeTrialDuration = $freeTrialDuration;
  }
  
  public function getFreeTrialDuration()
  {
    return $this->freeTrialDuration;
  }
  
  public function setIntroductoryPricingDetails(PromotionIntroductoryPricingDetails $introductoryPricingDetails)
  {
    $this->introductoryPricingDetails = $introductoryPricingDetails;
  }
  
  public function getIntroductoryPricingDetails()
  {
    return $this->introductoryPricingDetails;
  }
  
  public function setPromotion($promotion)
  {
    $this->promotion = $promotion;
  }
  
  public function getPromotion()
  {
    return $this->promotion;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SubscriptionPromotionSpec::class, 'Google_Service_PaymentsResellerSubscription_SubscriptionPromotionSpec');
