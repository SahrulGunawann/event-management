<?php


namespace Google\Service\Dataproc;

class YarnApplication extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_NEW = 'NEW';
  
  public const STATE_NEW_SAVING = 'NEW_SAVING';
  
  public const STATE_SUBMITTED = 'SUBMITTED';
  
  public const STATE_ACCEPTED = 'ACCEPTED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_FINISHED = 'FINISHED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_KILLED = 'KILLED';
  
  public $memoryMbSeconds;
  
  public $name;
  
  public $progress;
  
  public $state;
  
  public $trackingUrl;
  
  public $vcoreSeconds;

  
  public function setMemoryMbSeconds($memoryMbSeconds)
  {
    $this->memoryMbSeconds = $memoryMbSeconds;
  }
  
  public function getMemoryMbSeconds()
  {
    return $this->memoryMbSeconds;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProgress($progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTrackingUrl($trackingUrl)
  {
    $this->trackingUrl = $trackingUrl;
  }
  
  public function getTrackingUrl()
  {
    return $this->trackingUrl;
  }
  
  public function setVcoreSeconds($vcoreSeconds)
  {
    $this->vcoreSeconds = $vcoreSeconds;
  }
  
  public function getVcoreSeconds()
  {
    return $this->vcoreSeconds;
  }
}


class_alias(YarnApplication::class, 'Google_Service_Dataproc_YarnApplication');
