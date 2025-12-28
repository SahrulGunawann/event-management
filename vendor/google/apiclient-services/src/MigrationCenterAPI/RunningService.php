<?php


namespace Google\Service\MigrationCenterAPI;

class RunningService extends \Google\Model
{
  
  public const START_MODE_START_MODE_UNSPECIFIED = 'START_MODE_UNSPECIFIED';
  
  public const START_MODE_BOOT = 'BOOT';
  
  public const START_MODE_SYSTEM = 'SYSTEM';
  
  public const START_MODE_AUTO = 'AUTO';
  
  public const START_MODE_MANUAL = 'MANUAL';
  
  public const START_MODE_DISABLED = 'DISABLED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_PAUSED = 'PAUSED';
  
  public const STATE_STOPPED = 'STOPPED';
  
  public $cmdline;
  
  public $exePath;
  
  public $pid;
  
  public $serviceName;
  
  public $startMode;
  
  public $state;

  
  public function setCmdline($cmdline)
  {
    $this->cmdline = $cmdline;
  }
  
  public function getCmdline()
  {
    return $this->cmdline;
  }
  
  public function setExePath($exePath)
  {
    $this->exePath = $exePath;
  }
  
  public function getExePath()
  {
    return $this->exePath;
  }
  
  public function setPid($pid)
  {
    $this->pid = $pid;
  }
  
  public function getPid()
  {
    return $this->pid;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
  
  public function setStartMode($startMode)
  {
    $this->startMode = $startMode;
  }
  
  public function getStartMode()
  {
    return $this->startMode;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(RunningService::class, 'Google_Service_MigrationCenterAPI_RunningService');
