<?php


namespace Google\Service\PaymentsResellerSubscription;

class UserSession extends \Google\Model
{
  
  public $expireTime;
  
  public $token;

  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(UserSession::class, 'Google_Service_PaymentsResellerSubscription_UserSession');
