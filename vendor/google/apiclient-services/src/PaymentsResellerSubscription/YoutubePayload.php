<?php


namespace Google\Service\PaymentsResellerSubscription;

class YoutubePayload extends \Google\Collection
{
  
  public const PARTNER_PLAN_TYPE_PARTNER_PLAN_TYPE_UNSPECIFIED = 'PARTNER_PLAN_TYPE_UNSPECIFIED';
  
  public const PARTNER_PLAN_TYPE_PARTNER_PLAN_TYPE_STANDALONE = 'PARTNER_PLAN_TYPE_STANDALONE';
  
  public const PARTNER_PLAN_TYPE_PARTNER_PLAN_TYPE_HARD_BUNDLE = 'PARTNER_PLAN_TYPE_HARD_BUNDLE';
  
  public const PARTNER_PLAN_TYPE_PARTNER_PLAN_TYPE_SOFT_BUNDLE = 'PARTNER_PLAN_TYPE_SOFT_BUNDLE';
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


class_alias(YoutubePayload::class, 'Google_Service_PaymentsResellerSubscription_YoutubePayload');
