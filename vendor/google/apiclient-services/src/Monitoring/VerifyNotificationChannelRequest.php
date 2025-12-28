<?php


namespace Google\Service\Monitoring;

class VerifyNotificationChannelRequest extends \Google\Model
{
  
  public $code;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
}


class_alias(VerifyNotificationChannelRequest::class, 'Google_Service_Monitoring_VerifyNotificationChannelRequest');
