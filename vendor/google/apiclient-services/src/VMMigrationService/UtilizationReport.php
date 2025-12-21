<?php


namespace Google\Service\VMMigrationService;

class UtilizationReport extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const TIME_FRAME_TIME_FRAME_UNSPECIFIED = 'TIME_FRAME_UNSPECIFIED';
  
  public const TIME_FRAME_WEEK = 'WEEK';
  
  public const TIME_FRAME_MONTH = 'MONTH';
  
  public const TIME_FRAME_YEAR = 'YEAR';
  protected $collection_key = 'vms';
  
  public $createTime;
  
  public $displayName;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $frameEndTime;
  
  public $name;
  
  public $state;
  
  public $stateTime;
  
  public $timeFrame;
  
  public $vmCount;
  protected $vmsType = VmUtilizationInfo::class;
  protected $vmsDataType = 'array';

  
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
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setFrameEndTime($frameEndTime)
  {
    $this->frameEndTime = $frameEndTime;
  }
  
  public function getFrameEndTime()
  {
    return $this->frameEndTime;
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
  
  public function setStateTime($stateTime)
  {
    $this->stateTime = $stateTime;
  }
  
  public function getStateTime()
  {
    return $this->stateTime;
  }
  
  public function setTimeFrame($timeFrame)
  {
    $this->timeFrame = $timeFrame;
  }
  
  public function getTimeFrame()
  {
    return $this->timeFrame;
  }
  
  public function setVmCount($vmCount)
  {
    $this->vmCount = $vmCount;
  }
  
  public function getVmCount()
  {
    return $this->vmCount;
  }
  
  public function setVms($vms)
  {
    $this->vms = $vms;
  }
  
  public function getVms()
  {
    return $this->vms;
  }
}


class_alias(UtilizationReport::class, 'Google_Service_VMMigrationService_UtilizationReport');
