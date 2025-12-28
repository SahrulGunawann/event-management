<?php


namespace Google\Service\PaymentsResellerSubscription;

class PromotionIntroductoryPricingDetailsIntroductoryPricingSpec extends \Google\Model
{
  protected $discountAmountType = Amount::class;
  protected $discountAmountDataType = '';
  
  public $discountRatioMicros;
  
  public $recurrenceCount;
  
  public $regionCode;

  
  public function setDiscountAmount(Amount $discountAmount)
  {
    $this->discountAmount = $discountAmount;
  }
  
  public function getDiscountAmount()
  {
    return $this->discountAmount;
  }
  
  public function setDiscountRatioMicros($discountRatioMicros)
  {
    $this->discountRatioMicros = $discountRatioMicros;
  }
  
  public function getDiscountRatioMicros()
  {
    return $this->discountRatioMicros;
  }
  
  public function setRecurrenceCount($recurrenceCount)
  {
    $this->recurrenceCount = $recurrenceCount;
  }
  
  public function getRecurrenceCount()
  {
    return $this->recurrenceCount;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(PromotionIntroductoryPricingDetailsIntroductoryPricingSpec::class, 'Google_Service_PaymentsResellerSubscription_PromotionIntroductoryPricingDetailsIntroductoryPricingSpec');
