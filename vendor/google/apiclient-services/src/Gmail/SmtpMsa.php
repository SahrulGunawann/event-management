<?php


namespace Google\Service\Gmail;

class SmtpMsa extends \Google\Model
{
  
  public const SECURITY_MODE_securityModeUnspecified = 'securityModeUnspecified';
  
  public const SECURITY_MODE_none = 'none';
  
  public const SECURITY_MODE_ssl = 'ssl';
  
  public const SECURITY_MODE_starttls = 'starttls';
  
  public $host;
  
  public $password;
  
  public $port;
  
  public $securityMode;
  
  public $username;

  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setSecurityMode($securityMode)
  {
    $this->securityMode = $securityMode;
  }
  
  public function getSecurityMode()
  {
    return $this->securityMode;
  }
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
}


class_alias(SmtpMsa::class, 'Google_Service_Gmail_SmtpMsa');
