<?php


namespace Google\Service\AlertCenter;

class LoginDetails extends \Google\Model
{
  
  public $ipAddress;
  
  public $loginTime;

  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setLoginTime($loginTime)
  {
    $this->loginTime = $loginTime;
  }
  
  public function getLoginTime()
  {
    return $this->loginTime;
  }
}


class_alias(LoginDetails::class, 'Google_Service_AlertCenter_LoginDetails');
