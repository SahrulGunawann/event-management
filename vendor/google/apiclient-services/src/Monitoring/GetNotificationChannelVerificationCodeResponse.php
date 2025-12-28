<?php


namespace Google\Service\Monitoring;

class GetNotificationChannelVerificationCodeResponse extends \Google\Model
{
  
  public $code;
  
  public $expireTime;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
}


class_alias(GetNotificationChannelVerificationCodeResponse::class, 'Google_Service_Monitoring_GetNotificationChannelVerificationCodeResponse');
