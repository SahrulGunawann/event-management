<?php


namespace Google\Service\MyBusinessVerifications;

class Verification extends \Google\Model
{
  
  public const METHOD_VERIFICATION_METHOD_UNSPECIFIED = 'VERIFICATION_METHOD_UNSPECIFIED';
  
  public const METHOD_ADDRESS = 'ADDRESS';
  
  public const METHOD_EMAIL = 'EMAIL';
  
  public const METHOD_PHONE_CALL = 'PHONE_CALL';
  
  public const METHOD_SMS = 'SMS';
  
  public const METHOD_AUTO = 'AUTO';
  
  public const METHOD_VETTED_PARTNER = 'VETTED_PARTNER';
  
  public const METHOD_TRUSTED_PARTNER = 'TRUSTED_PARTNER';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public const STATE_FAILED = 'FAILED';
  
  public $announcement;
  
  public $createTime;
  
  public $method;
  
  public $name;
  
  public $state;

  
  public function setAnnouncement($announcement)
  {
    $this->announcement = $announcement;
  }
  
  public function getAnnouncement()
  {
    return $this->announcement;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Verification::class, 'Google_Service_MyBusinessVerifications_Verification');
