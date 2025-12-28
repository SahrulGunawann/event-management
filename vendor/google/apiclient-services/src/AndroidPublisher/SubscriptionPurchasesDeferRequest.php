<?php


namespace Google\Service\AndroidPublisher;

class SubscriptionPurchasesDeferRequest extends \Google\Model
{
  protected $deferralInfoType = SubscriptionDeferralInfo::class;
  protected $deferralInfoDataType = '';

  
  public function setDeferralInfo(SubscriptionDeferralInfo $deferralInfo)
  {
    $this->deferralInfo = $deferralInfo;
  }
  
  public function getDeferralInfo()
  {
    return $this->deferralInfo;
  }
}


class_alias(SubscriptionPurchasesDeferRequest::class, 'Google_Service_AndroidPublisher_SubscriptionPurchasesDeferRequest');
