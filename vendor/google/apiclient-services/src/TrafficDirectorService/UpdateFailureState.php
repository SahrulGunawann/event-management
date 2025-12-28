<?php


namespace Google\Service\TrafficDirectorService;

class UpdateFailureState extends \Google\Model
{
  
  public $details;
  
  public $failedConfiguration;
  
  public $lastUpdateAttempt;
  
  public $versionInfo;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setFailedConfiguration($failedConfiguration)
  {
    $this->failedConfiguration = $failedConfiguration;
  }
  
  public function getFailedConfiguration()
  {
    return $this->failedConfiguration;
  }
  
  public function setLastUpdateAttempt($lastUpdateAttempt)
  {
    $this->lastUpdateAttempt = $lastUpdateAttempt;
  }
  
  public function getLastUpdateAttempt()
  {
    return $this->lastUpdateAttempt;
  }
  
  public function setVersionInfo($versionInfo)
  {
    $this->versionInfo = $versionInfo;
  }
  
  public function getVersionInfo()
  {
    return $this->versionInfo;
  }
}


class_alias(UpdateFailureState::class, 'Google_Service_TrafficDirectorService_UpdateFailureState');
