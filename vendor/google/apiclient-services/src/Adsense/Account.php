<?php


namespace Google\Service\Adsense;

class Account extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_READY = 'READY';
  
  public const STATE_NEEDS_ATTENTION = 'NEEDS_ATTENTION';
  
  public const STATE_CLOSED = 'CLOSED';
  protected $collection_key = 'pendingTasks';
  
  public $createTime;
  
  public $displayName;
  
  public $name;
  
  public $pendingTasks;
  
  public $premium;
  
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
  
  public function setPendingTasks($pendingTasks)
  {
    $this->pendingTasks = $pendingTasks;
  }
  
  public function getPendingTasks()
  {
    return $this->pendingTasks;
  }
  
  public function setPremium($premium)
  {
    $this->premium = $premium;
  }
  
  public function getPremium()
  {
    return $this->premium;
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


class_alias(Account::class, 'Google_Service_Adsense_Account');
