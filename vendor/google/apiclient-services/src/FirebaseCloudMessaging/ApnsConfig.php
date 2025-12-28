<?php


namespace Google\Service\FirebaseCloudMessaging;

class ApnsConfig extends \Google\Model
{
  protected $fcmOptionsType = ApnsFcmOptions::class;
  protected $fcmOptionsDataType = '';
  
  public $headers;
  
  public $liveActivityToken;
  
  public $payload;

  
  public function setFcmOptions(ApnsFcmOptions $fcmOptions)
  {
    $this->fcmOptions = $fcmOptions;
  }
  
  public function getFcmOptions()
  {
    return $this->fcmOptions;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setLiveActivityToken($liveActivityToken)
  {
    $this->liveActivityToken = $liveActivityToken;
  }
  
  public function getLiveActivityToken()
  {
    return $this->liveActivityToken;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
}


class_alias(ApnsConfig::class, 'Google_Service_FirebaseCloudMessaging_ApnsConfig');
