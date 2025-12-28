<?php


namespace Google\Service\Dataproc;

class ApplicationAttemptInfo extends \Google\Model
{
  
  public $appSparkVersion;
  
  public $attemptId;
  
  public $completed;
  
  public $durationMillis;
  
  public $endTime;
  
  public $lastUpdated;
  
  public $sparkUser;
  
  public $startTime;

  
  public function setAppSparkVersion($appSparkVersion)
  {
    $this->appSparkVersion = $appSparkVersion;
  }
  
  public function getAppSparkVersion()
  {
    return $this->appSparkVersion;
  }
  
  public function setAttemptId($attemptId)
  {
    $this->attemptId = $attemptId;
  }
  
  public function getAttemptId()
  {
    return $this->attemptId;
  }
  
  public function setCompleted($completed)
  {
    $this->completed = $completed;
  }
  
  public function getCompleted()
  {
    return $this->completed;
  }
  
  public function setDurationMillis($durationMillis)
  {
    $this->durationMillis = $durationMillis;
  }
  
  public function getDurationMillis()
  {
    return $this->durationMillis;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setLastUpdated($lastUpdated)
  {
    $this->lastUpdated = $lastUpdated;
  }
  
  public function getLastUpdated()
  {
    return $this->lastUpdated;
  }
  
  public function setSparkUser($sparkUser)
  {
    $this->sparkUser = $sparkUser;
  }
  
  public function getSparkUser()
  {
    return $this->sparkUser;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(ApplicationAttemptInfo::class, 'Google_Service_Dataproc_ApplicationAttemptInfo');
