<?php


namespace Google\Service\GKEHub;

class ConfigManagementConfigSyncState extends \Google\Collection
{
  
  public const CLUSTER_LEVEL_STOP_SYNCING_STATE_STOP_SYNCING_STATE_UNSPECIFIED = 'STOP_SYNCING_STATE_UNSPECIFIED';
  
  public const CLUSTER_LEVEL_STOP_SYNCING_STATE_NOT_STOPPED = 'NOT_STOPPED';
  
  public const CLUSTER_LEVEL_STOP_SYNCING_STATE_PENDING = 'PENDING';
  
  public const CLUSTER_LEVEL_STOP_SYNCING_STATE_STOPPED = 'STOPPED';
  
  public const REPOSYNC_CRD_CRD_STATE_UNSPECIFIED = 'CRD_STATE_UNSPECIFIED';
  
  public const REPOSYNC_CRD_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const REPOSYNC_CRD_INSTALLED = 'INSTALLED';
  
  public const REPOSYNC_CRD_TERMINATING = 'TERMINATING';
  
  public const REPOSYNC_CRD_INSTALLING = 'INSTALLING';
  
  public const ROOTSYNC_CRD_CRD_STATE_UNSPECIFIED = 'CRD_STATE_UNSPECIFIED';
  
  public const ROOTSYNC_CRD_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const ROOTSYNC_CRD_INSTALLED = 'INSTALLED';
  
  public const ROOTSYNC_CRD_TERMINATING = 'TERMINATING';
  
  public const ROOTSYNC_CRD_INSTALLING = 'INSTALLING';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CONFIG_SYNC_NOT_INSTALLED = 'CONFIG_SYNC_NOT_INSTALLED';
  
  public const STATE_CONFIG_SYNC_INSTALLED = 'CONFIG_SYNC_INSTALLED';
  
  public const STATE_CONFIG_SYNC_ERROR = 'CONFIG_SYNC_ERROR';
  
  public const STATE_CONFIG_SYNC_PENDING = 'CONFIG_SYNC_PENDING';
  protected $collection_key = 'errors';
  
  public $clusterLevelStopSyncingState;
  
  public $crCount;
  protected $deploymentStateType = ConfigManagementConfigSyncDeploymentState::class;
  protected $deploymentStateDataType = '';
  protected $errorsType = ConfigManagementConfigSyncError::class;
  protected $errorsDataType = 'array';
  
  public $reposyncCrd;
  
  public $rootsyncCrd;
  
  public $state;
  protected $syncStateType = ConfigManagementSyncState::class;
  protected $syncStateDataType = '';
  protected $versionType = ConfigManagementConfigSyncVersion::class;
  protected $versionDataType = '';

  
  public function setClusterLevelStopSyncingState($clusterLevelStopSyncingState)
  {
    $this->clusterLevelStopSyncingState = $clusterLevelStopSyncingState;
  }
  
  public function getClusterLevelStopSyncingState()
  {
    return $this->clusterLevelStopSyncingState;
  }
  
  public function setCrCount($crCount)
  {
    $this->crCount = $crCount;
  }
  
  public function getCrCount()
  {
    return $this->crCount;
  }
  
  public function setDeploymentState(ConfigManagementConfigSyncDeploymentState $deploymentState)
  {
    $this->deploymentState = $deploymentState;
  }
  
  public function getDeploymentState()
  {
    return $this->deploymentState;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setReposyncCrd($reposyncCrd)
  {
    $this->reposyncCrd = $reposyncCrd;
  }
  
  public function getReposyncCrd()
  {
    return $this->reposyncCrd;
  }
  
  public function setRootsyncCrd($rootsyncCrd)
  {
    $this->rootsyncCrd = $rootsyncCrd;
  }
  
  public function getRootsyncCrd()
  {
    return $this->rootsyncCrd;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSyncState(ConfigManagementSyncState $syncState)
  {
    $this->syncState = $syncState;
  }
  
  public function getSyncState()
  {
    return $this->syncState;
  }
  
  public function setVersion(ConfigManagementConfigSyncVersion $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ConfigManagementConfigSyncState::class, 'Google_Service_GKEHub_ConfigManagementConfigSyncState');
