<?php


namespace Google\Service\PaymentsResellerSubscription;

class Extension extends \Google\Model
{
  protected $durationType = Duration::class;
  protected $durationDataType = '';
  
  public $partnerUserToken;

  
  public function setDuration(Duration $duration)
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


class_alias(Extension::class, 'Google_Service_PaymentsResellerSubscription_Extension');
