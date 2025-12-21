<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1Promotion extends \Google\Collection
{
  protected $collection_key = 'titles';
  
  public $applicableProducts;
  
  public $endTime;
  protected $freeTrialDurationType = GoogleCloudPaymentsResellerSubscriptionV1Duration::class;
  protected $freeTrialDurationDataType = '';
  protected $introductoryPricingDetailsType = GoogleCloudPaymentsResellerSubscriptionV1PromotionIntroductoryPricingDetails::class;
  protected $introductoryPricingDetailsDataType = '';
  
  public $name;
  
  public $promotionType;
  
  public $regionCodes;
  
  public $startTime;
  protected $titlesType = GoogleTypeLocalizedText::class;
  protected $titlesDataType = 'array';

  
  public function setApplicableProducts($applicableProducts)
  {
    $this->applicableProducts = $applicableProducts;
  }
  
  public function getApplicableProducts()
  {
    return $this->applicableProducts;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setFreeTrialDuration(GoogleCloudPaymentsResellerSubscriptionV1Duration $freeTrialDuration)
  {
    $this->freeTrialDuration = $freeTrialDuration;
  }
  
  public function getFreeTrialDuration()
  {
    return $this->freeTrialDuration;
  }
  
  public function setIntroductoryPricingDetails(GoogleCloudPaymentsResellerSubscriptionV1PromotionIntroductoryPricingDetails $introductoryPricingDetails)
  {
    $this->introductoryPricingDetails = $introductoryPricingDetails;
  }
  
  public function getIntroductoryPricingDetails()
  {
    return $this->introductoryPricingDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPromotionType($promotionType)
  {
    $this->promotionType = $promotionType;
  }
  
  public function getPromotionType()
  {
    return $this->promotionType;
  }
  
  public function setRegionCodes($regionCodes)
  {
    $this->regionCodes = $regionCodes;
  }
  
  public function getRegionCodes()
  {
    return $this->regionCodes;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setTitles($titles)
  {
    $this->titles = $titles;
  }
  
  public function getTitles()
  {
    return $this->titles;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1Promotion::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1Promotion');
