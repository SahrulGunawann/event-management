<?php


namespace Google\Service\OracleDatabase;

class AutonomousDatabaseStandbySummary extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_STOPPED = 'STOPPED';
  
  public const STATE_STARTING = 'STARTING';
  
  public const STATE_TERMINATING = 'TERMINATING';
  
  public const STATE_TERMINATED = 'TERMINATED';
  
  public const STATE_UNAVAILABLE = 'UNAVAILABLE';
  
  public const STATE_RESTORE_IN_PROGRESS = 'RESTORE_IN_PROGRESS';
  
  public const STATE_RESTORE_FAILED = 'RESTORE_FAILED';
  
  public const STATE_BACKUP_IN_PROGRESS = 'BACKUP_IN_PROGRESS';
  
  public const STATE_SCALE_IN_PROGRESS = 'SCALE_IN_PROGRESS';
  
  public const STATE_AVAILABLE_NEEDS_ATTENTION = 'AVAILABLE_NEEDS_ATTENTION';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_MAINTENANCE_IN_PROGRESS = 'MAINTENANCE_IN_PROGRESS';
  
  public const STATE_RESTARTING = 'RESTARTING';
  
  public const STATE_RECREATING = 'RECREATING';
  
  public const STATE_ROLE_CHANGE_IN_PROGRESS = 'ROLE_CHANGE_IN_PROGRESS';
  
  public const STATE_UPGRADING = 'UPGRADING';
  
  public const STATE_INACCESSIBLE = 'INACCESSIBLE';
  
  public const STATE_STANDBY = 'STANDBY';
  
  public $dataGuardRoleChangedTime;
  
  public $disasterRecoveryRoleChangedTime;
  
  public $lagTimeDuration;
  
  public $lifecycleDetails;
  
  public $state;

  
  public function setDataGuardRoleChangedTime($dataGuardRoleChangedTime)
  {
    $this->dataGuardRoleChangedTime = $dataGuardRoleChangedTime;
  }
  
  public function getDataGuardRoleChangedTime()
  {
    return $this->dataGuardRoleChangedTime;
  }
  
  public function setDisasterRecoveryRoleChangedTime($disasterRecoveryRoleChangedTime)
  {
    $this->disasterRecoveryRoleChangedTime = $disasterRecoveryRoleChangedTime;
  }
  
  public function getDisasterRecoveryRoleChangedTime()
  {
    return $this->disasterRecoveryRoleChangedTime;
  }
  
  public function setLagTimeDuration($lagTimeDuration)
  {
    $this->lagTimeDuration = $lagTimeDuration;
  }
  
  public function getLagTimeDuration()
  {
    return $this->lagTimeDuration;
  }
  
  public function setLifecycleDetails($lifecycleDetails)
  {
    $this->lifecycleDetails = $lifecycleDetails;
  }
  
  public function getLifecycleDetails()
  {
    return $this->lifecycleDetails;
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


class_alias(AutonomousDatabaseStandbySummary::class, 'Google_Service_OracleDatabase_AutonomousDatabaseStandbySummary');
