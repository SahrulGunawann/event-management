<?php


namespace Google\Service\Monitoring;

class GetNotificationChannelVerificationCodeRequest extends \Google\Model
{
  
  public $expireTime;

  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
}


class_alias(GetNotificationChannelVerificationCodeRequest::class, 'Google_Service_Monitoring_GetNotificationChannelVerificationCodeRequest');
