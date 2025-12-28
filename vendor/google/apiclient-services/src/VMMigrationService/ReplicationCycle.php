<?php


namespace Google\Service\VMMigrationService;

class ReplicationCycle extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_PAUSED = 'PAUSED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  protected $collection_key = 'warnings';
  
  public $cycleNumber;
  
  public $endTime;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $name;
  
  public $progressPercent;
  
  public $startTime;
  
  public $state;
  protected $stepsType = CycleStep::class;
  protected $stepsDataType = 'array';
  
  public $totalPauseDuration;
  protected $warningsType = MigrationWarning::class;
  protected $warningsDataType = 'array';

  
  public function setCycleNumber($cycleNumber)
  {
    $this->cycleNumber = $cycleNumber;
  }
  
  public function getCycleNumber()
  {
    return $this->cycleNumber;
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
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSteps($steps)
  {
    $this->steps = $steps;
  }
  
  public function getSteps()
  {
    return $this->steps;
  }
  
  public function setTotalPauseDuration($totalPauseDuration)
  {
    $this->totalPauseDuration = $totalPauseDuration;
  }
  
  public function getTotalPauseDuration()
  {
    return $this->totalPauseDuration;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(ReplicationCycle::class, 'Google_Service_VMMigrationService_ReplicationCycle');
