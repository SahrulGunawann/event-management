<?php


namespace Google\Service\Clouderrorreporting;

class ErrorGroupStats extends \Google\Collection
{
  protected $collection_key = 'timedCounts';
  protected $affectedServicesType = ServiceContext::class;
  protected $affectedServicesDataType = 'array';
  
  public $affectedUsersCount;
  
  public $count;
  
  public $firstSeenTime;
  protected $groupType = ErrorGroup::class;
  protected $groupDataType = '';
  
  public $lastSeenTime;
  
  public $numAffectedServices;
  protected $representativeType = ErrorEvent::class;
  protected $representativeDataType = '';
  protected $timedCountsType = TimedCount::class;
  protected $timedCountsDataType = 'array';

  
  public function setAffectedServices($affectedServices)
  {
    $this->affectedServices = $affectedServices;
  }
  
  public function getAffectedServices()
  {
    return $this->affectedServices;
  }
  
  public function setAffectedUsersCount($affectedUsersCount)
  {
    $this->affectedUsersCount = $affectedUsersCount;
  }
  
  public function getAffectedUsersCount()
  {
    return $this->affectedUsersCount;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setFirstSeenTime($firstSeenTime)
  {
    $this->firstSeenTime = $firstSeenTime;
  }
  
  public function getFirstSeenTime()
  {
    return $this->firstSeenTime;
  }
  
  public function setGroup(ErrorGroup $group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setLastSeenTime($lastSeenTime)
  {
    $this->lastSeenTime = $lastSeenTime;
  }
  
  public function getLastSeenTime()
  {
    return $this->lastSeenTime;
  }
  
  public function setNumAffectedServices($numAffectedServices)
  {
    $this->numAffectedServices = $numAffectedServices;
  }
  
  public function getNumAffectedServices()
  {
    return $this->numAffectedServices;
  }
  
  public function setRepresentative(ErrorEvent $representative)
  {
    $this->representative = $representative;
  }
  
  public function getRepresentative()
  {
    return $this->representative;
  }
  
  public function setTimedCounts($timedCounts)
  {
    $this->timedCounts = $timedCounts;
  }
  
  public function getTimedCounts()
  {
    return $this->timedCounts;
  }
}


class_alias(ErrorGroupStats::class, 'Google_Service_Clouderrorreporting_ErrorGroupStats');
