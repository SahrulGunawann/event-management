<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaConnectorRun extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_OVERRUN = 'OVERRUN';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_WARNING = 'WARNING';
  
  public const STATE_SKIPPED = 'SKIPPED';
  
  public const TRIGGER_TRIGGER_UNSPECIFIED = 'TRIGGER_UNSPECIFIED';
  
  public const TRIGGER_SCHEDULER = 'SCHEDULER';
  
  public const TRIGGER_INITIALIZATION = 'INITIALIZATION';
  
  public const TRIGGER_RESUME = 'RESUME';
  
  public const TRIGGER_MANUAL = 'MANUAL';
  protected $collection_key = 'errors';
  
  public $endTime;
  protected $entityRunsType = GoogleCloudDiscoveryengineV1alphaConnectorRunEntityRun::class;
  protected $entityRunsDataType = 'array';
  protected $errorsType = GoogleRpcStatus::class;
  protected $errorsDataType = 'array';
  
  public $latestPauseTime;
  
  public $name;
  
  public $startTime;
  
  public $state;
  
  public $stateUpdateTime;
  
  public $trigger;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setEntityRuns($entityRuns)
  {
    $this->entityRuns = $entityRuns;
  }
  
  public function getEntityRuns()
  {
    return $this->entityRuns;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setLatestPauseTime($latestPauseTime)
  {
    $this->latestPauseTime = $latestPauseTime;
  }
  
  public function getLatestPauseTime()
  {
    return $this->latestPauseTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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
  
  public function setStateUpdateTime($stateUpdateTime)
  {
    $this->stateUpdateTime = $stateUpdateTime;
  }
  
  public function getStateUpdateTime()
  {
    return $this->stateUpdateTime;
  }
  
  public function setTrigger($trigger)
  {
    $this->trigger = $trigger;
  }
  
  public function getTrigger()
  {
    return $this->trigger;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaConnectorRun::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaConnectorRun');
