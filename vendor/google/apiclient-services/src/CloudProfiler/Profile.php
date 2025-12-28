<?php


namespace Google\Service\CloudProfiler;

class Profile extends \Google\Model
{
  
  public const PROFILE_TYPE_PROFILE_TYPE_UNSPECIFIED = 'PROFILE_TYPE_UNSPECIFIED';
  
  public const PROFILE_TYPE_CPU = 'CPU';
  
  public const PROFILE_TYPE_WALL = 'WALL';
  
  public const PROFILE_TYPE_HEAP = 'HEAP';
  
  public const PROFILE_TYPE_THREADS = 'THREADS';
  
  public const PROFILE_TYPE_CONTENTION = 'CONTENTION';
  
  public const PROFILE_TYPE_PEAK_HEAP = 'PEAK_HEAP';
  
  public const PROFILE_TYPE_HEAP_ALLOC = 'HEAP_ALLOC';
  protected $deploymentType = Deployment::class;
  protected $deploymentDataType = '';
  
  public $duration;
  
  public $labels;
  
  public $name;
  
  public $profileBytes;
  
  public $profileType;
  
  public $startTime;

  
  public function setDeployment(Deployment $deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProfileBytes($profileBytes)
  {
    $this->profileBytes = $profileBytes;
  }
  
  public function getProfileBytes()
  {
    return $this->profileBytes;
  }
  
  public function setProfileType($profileType)
  {
    $this->profileType = $profileType;
  }
  
  public function getProfileType()
  {
    return $this->profileType;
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


class_alias(Profile::class, 'Google_Service_CloudProfiler_Profile');
