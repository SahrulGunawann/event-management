<?php


namespace Google\Service\VMMigrationService;

class UpgradeStatus extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $previousVersion;
  
  public $startTime;
  
  public $state;
  
  public $version;

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setPreviousVersion($previousVersion)
  {
    $this->previousVersion = $previousVersion;
  }
  
  public function getPreviousVersion()
  {
    return $this->previousVersion;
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
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(UpgradeStatus::class, 'Google_Service_VMMigrationService_UpgradeStatus');
