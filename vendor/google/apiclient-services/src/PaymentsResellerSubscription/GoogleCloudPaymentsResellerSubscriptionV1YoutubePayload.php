<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1YoutubePayload extends \Google\Collection
{
  protected $collection_key = 'partnerEligibilityIds';
  
  public $accessEndTime;
  
  public $partnerEligibilityIds;
  
  public $partnerPlanType;

  
  public function setAccessEndTime($accessEndTime)
  {
    $this->accessEndTime = $accessEndTime;
  }
  
  public function getAccessEndTime()
  {
    return $this->accessEndTime;
  }
  
  public function setPartnerEligibilityIds($partnerEligibilityIds)
  {
    $this->partnerEligibilityIds = $partnerEligibilityIds;
  }
  
  public function getPartnerEligibilityIds()
  {
    return $this->partnerEligibilityIds;
  }
  
  public function setPartnerPlanType($partnerPlanType)
  {
    $this->partnerPlanType = $partnerPlanType;
  }
  
  public function getPartnerPlanType()
  {
    return $this->partnerPlanType;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1YoutubePayload::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1YoutubePayload');
