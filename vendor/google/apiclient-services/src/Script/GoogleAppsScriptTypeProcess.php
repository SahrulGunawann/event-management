<?php


namespace Google\Service\Script;

class GoogleAppsScriptTypeProcess extends \Google\Model
{
  
  public const PROCESS_STATUS_PROCESS_STATUS_UNSPECIFIED = 'PROCESS_STATUS_UNSPECIFIED';
  
  public const PROCESS_STATUS_RUNNING = 'RUNNING';
  
  public const PROCESS_STATUS_PAUSED = 'PAUSED';
  
  public const PROCESS_STATUS_COMPLETED = 'COMPLETED';
  
  public const PROCESS_STATUS_CANCELED = 'CANCELED';
  
  public const PROCESS_STATUS_FAILED = 'FAILED';
  
  public const PROCESS_STATUS_TIMED_OUT = 'TIMED_OUT';
  
  public const PROCESS_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const PROCESS_STATUS_DELAYED = 'DELAYED';
  
  public const PROCESS_STATUS_EXECUTION_DISABLED = 'EXECUTION_DISABLED';
  
  public const PROCESS_TYPE_PROCESS_TYPE_UNSPECIFIED = 'PROCESS_TYPE_UNSPECIFIED';
  
  public const PROCESS_TYPE_ADD_ON = 'ADD_ON';
  
  public const PROCESS_TYPE_EXECUTION_API = 'EXECUTION_API';
  
  public const PROCESS_TYPE_TIME_DRIVEN = 'TIME_DRIVEN';
  
  public const PROCESS_TYPE_TRIGGER = 'TRIGGER';
  
  public const PROCESS_TYPE_WEBAPP = 'WEBAPP';
  
  public const PROCESS_TYPE_EDITOR = 'EDITOR';
  
  public const PROCESS_TYPE_SIMPLE_TRIGGER = 'SIMPLE_TRIGGER';
  
  public const PROCESS_TYPE_MENU = 'MENU';
  
  public const PROCESS_TYPE_BATCH_TASK = 'BATCH_TASK';
  
  public const RUNTIME_VERSION_RUNTIME_VERSION_UNSPECIFIED = 'RUNTIME_VERSION_UNSPECIFIED';
  
  public const RUNTIME_VERSION_DEPRECATED_ES5 = 'DEPRECATED_ES5';
  
  public const RUNTIME_VERSION_V8 = 'V8';
  
  public const USER_ACCESS_LEVEL_USER_ACCESS_LEVEL_UNSPECIFIED = 'USER_ACCESS_LEVEL_UNSPECIFIED';
  
  public const USER_ACCESS_LEVEL_NONE = 'NONE';
  
  public const USER_ACCESS_LEVEL_READ = 'READ';
  
  public const USER_ACCESS_LEVEL_WRITE = 'WRITE';
  
  public const USER_ACCESS_LEVEL_OWNER = 'OWNER';
  
  public $duration;
  
  public $functionName;
  
  public $processStatus;
  
  public $processType;
  
  public $projectName;
  
  public $runtimeVersion;
  
  public $startTime;
  
  public $userAccessLevel;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setFunctionName($functionName)
  {
    $this->functionName = $functionName;
  }
  
  public function getFunctionName()
  {
    return $this->functionName;
  }
  
  public function setProcessStatus($processStatus)
  {
    $this->processStatus = $processStatus;
  }
  
  public function getProcessStatus()
  {
    return $this->processStatus;
  }
  
  public function setProcessType($processType)
  {
    $this->processType = $processType;
  }
  
  public function getProcessType()
  {
    return $this->processType;
  }
  
  public function setProjectName($projectName)
  {
    $this->projectName = $projectName;
  }
  
  public function getProjectName()
  {
    return $this->projectName;
  }
  
  public function setRuntimeVersion($runtimeVersion)
  {
    $this->runtimeVersion = $runtimeVersion;
  }
  
  public function getRuntimeVersion()
  {
    return $this->runtimeVersion;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setUserAccessLevel($userAccessLevel)
  {
    $this->userAccessLevel = $userAccessLevel;
  }
  
  public function getUserAccessLevel()
  {
    return $this->userAccessLevel;
  }
}


class_alias(GoogleAppsScriptTypeProcess::class, 'Google_Service_Script_GoogleAppsScriptTypeProcess');
