<?php


namespace Google\Service\AdSensePlatform;

class Account extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_UNCHECKED = 'UNCHECKED';
  
  public const STATE_APPROVED = 'APPROVED';
  
  public const STATE_DISAPPROVED = 'DISAPPROVED';
  
  public $createTime;
  
  public $creationRequestId;
  
  public $displayName;
  
  public $name;
  
  public $regionCode;
  
  public $state;
  protected $timeZoneType = TimeZone::class;
  protected $timeZoneDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreationRequestId($creationRequestId)
  {
    $this->creationRequestId = $creationRequestId;
  }
  
  public function getCreationRequestId()
  {
    return $this->creationRequestId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTimeZone(TimeZone $timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(Account::class, 'Google_Service_AdSensePlatform_Account');
