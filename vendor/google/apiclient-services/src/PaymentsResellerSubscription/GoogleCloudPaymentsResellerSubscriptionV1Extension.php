<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1Extension extends \Google\Model
{
  protected $durationType = GoogleCloudPaymentsResellerSubscriptionV1Duration::class;
  protected $durationDataType = '';
  
  public $partnerUserToken;

  
  public function setDuration(GoogleCloudPaymentsResellerSubscriptionV1Duration $duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setPartnerUserToken($partnerUserToken)
  {
    $this->partnerUserToken = $partnerUserToken;
  }
  
  public function getPartnerUserToken()
  {
    return $this->partnerUserToken;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1Extension::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1Extension');
