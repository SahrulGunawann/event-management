<?php


namespace Google\Service\VMMigrationService;

class CutoverJob extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_ADAPTING_OS = 'ADAPTING_OS';
  protected $collection_key = 'steps';
  protected $computeEngineDisksTargetDetailsType = ComputeEngineDisksTargetDetails::class;
  protected $computeEngineDisksTargetDetailsDataType = '';
  protected $computeEngineTargetDetailsType = ComputeEngineTargetDetails::class;
  protected $computeEngineTargetDetailsDataType = '';
  
  public $createTime;
  
  public $endTime;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $name;
  
  public $progressPercent;
  
  public $state;
  
  public $stateMessage;
  
  public $stateTime;
  protected $stepsType = CutoverStep::class;
  protected $stepsDataType = 'array';

  
  public function setComputeEngineDisksTargetDetails(ComputeEngineDisksTargetDetails $computeEngineDisksTargetDetails)
  {
    $this->computeEngineDisksTargetDetails = $computeEngineDisksTargetDetails;
  }
  
  public function getComputeEngineDisksTargetDetails()
  {
    return $this->computeEngineDisksTargetDetails;
  }
  
  public function setComputeEngineTargetDetails(ComputeEngineTargetDetails $computeEngineTargetDetails)
  {
    $this->computeEngineTargetDetails = $computeEngineTargetDetails;
  }
  
  public function getComputeEngineTargetDetails()
  {
    return $this->computeEngineTargetDetails;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProgressPercent($progressPercent)
  {
    $this->progressPercent = $progressPercent;
  }
  
  public function getProgressPercent()
  {
    return $this->progressPercent;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateMessage($stateMessage)
  {
    $this->stateMessage = $stateMessage;
  }
  
  public function getStateMessage()
  {
    return $this->stateMessage;
  }
  
  public function setStateTime($stateTime)
  {
    $this->stateTime = $stateTime;
  }
  
  public function getStateTime()
  {
    return $this->stateTime;
  }
  
  public function setSteps($steps)
  {
    $this->steps = $steps;
  }
  
  public function getSteps()
  {
    return $this->steps;
  }
}


class_alias(CutoverJob::class, 'Google_Service_VMMigrationService_CutoverJob');
