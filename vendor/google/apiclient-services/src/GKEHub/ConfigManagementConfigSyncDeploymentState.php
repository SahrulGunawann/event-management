<?php


namespace Google\Service\GKEHub;

class ConfigManagementConfigSyncDeploymentState extends \Google\Model
{
  
  public const ADMISSION_WEBHOOK_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const ADMISSION_WEBHOOK_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const ADMISSION_WEBHOOK_INSTALLED = 'INSTALLED';
  
  public const ADMISSION_WEBHOOK_ERROR = 'ERROR';
  
  public const ADMISSION_WEBHOOK_PENDING = 'PENDING';
  
  public const GIT_SYNC_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const GIT_SYNC_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const GIT_SYNC_INSTALLED = 'INSTALLED';
  
  public const GIT_SYNC_ERROR = 'ERROR';
  
  public const GIT_SYNC_PENDING = 'PENDING';
  
  public const IMPORTER_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const IMPORTER_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const IMPORTER_INSTALLED = 'INSTALLED';
  
  public const IMPORTER_ERROR = 'ERROR';
  
  public const IMPORTER_PENDING = 'PENDING';
  
  public const MONITOR_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const MONITOR_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const MONITOR_INSTALLED = 'INSTALLED';
  
  public const MONITOR_ERROR = 'ERROR';
  
  public const MONITOR_PENDING = 'PENDING';
  
  public const OTEL_COLLECTOR_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const OTEL_COLLECTOR_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const OTEL_COLLECTOR_INSTALLED = 'INSTALLED';
  
  public const OTEL_COLLECTOR_ERROR = 'ERROR';
  
  public const OTEL_COLLECTOR_PENDING = 'PENDING';
  
  public const RECONCILER_MANAGER_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const RECONCILER_MANAGER_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const RECONCILER_MANAGER_INSTALLED = 'INSTALLED';
  
  public const RECONCILER_MANAGER_ERROR = 'ERROR';
  
  public const RECONCILER_MANAGER_PENDING = 'PENDING';
  
  public const RESOURCE_GROUP_CONTROLLER_MANAGER_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const RESOURCE_GROUP_CONTROLLER_MANAGER_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const RESOURCE_GROUP_CONTROLLER_MANAGER_INSTALLED = 'INSTALLED';
  
  public const RESOURCE_GROUP_CONTROLLER_MANAGER_ERROR = 'ERROR';
  
  public const RESOURCE_GROUP_CONTROLLER_MANAGER_PENDING = 'PENDING';
  
  public const ROOT_RECONCILER_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const ROOT_RECONCILER_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const ROOT_RECONCILER_INSTALLED = 'INSTALLED';
  
  public const ROOT_RECONCILER_ERROR = 'ERROR';
  
  public const ROOT_RECONCILER_PENDING = 'PENDING';
  
  public const SYNCER_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const SYNCER_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const SYNCER_INSTALLED = 'INSTALLED';
  
  public const SYNCER_ERROR = 'ERROR';
  
  public const SYNCER_PENDING = 'PENDING';
  
  public $admissionWebhook;
  
  public $gitSync;
  
  public $importer;
  
  public $monitor;
  
  public $otelCollector;
  
  public $reconcilerManager;
  
  public $resourceGroupControllerManager;
  
  public $rootReconciler;
  
  public $syncer;

  
  public function setAdmissionWebhook($admissionWebhook)
  {
    $this->admissionWebhook = $admissionWebhook;
  }
  
  public function getAdmissionWebhook()
  {
    return $this->admissionWebhook;
  }
  
  public function setGitSync($gitSync)
  {
    $this->gitSync = $gitSync;
  }
  
  public function getGitSync()
  {
    return $this->gitSync;
  }
  
  public function setImporter($importer)
  {
    $this->importer = $importer;
  }
  
  public function getImporter()
  {
    return $this->importer;
  }
  
  public function setMonitor($monitor)
  {
    $this->monitor = $monitor;
  }
  
  public function getMonitor()
  {
    return $this->monitor;
  }
  
  public function setOtelCollector($otelCollector)
  {
    $this->otelCollector = $otelCollector;
  }
  
  public function getOtelCollector()
  {
    return $this->otelCollector;
  }
  
  public function setReconcilerManager($reconcilerManager)
  {
    $this->reconcilerManager = $reconcilerManager;
  }
  
  public function getReconcilerManager()
  {
    return $this->reconcilerManager;
  }
  
  public function setResourceGroupControllerManager($resourceGroupControllerManager)
  {
    $this->resourceGroupControllerManager = $resourceGroupControllerManager;
  }
  
  public function getResourceGroupControllerManager()
  {
    return $this->resourceGroupControllerManager;
  }
  
  public function setRootReconciler($rootReconciler)
  {
    $this->rootReconciler = $rootReconciler;
  }
  
  public function getRootReconciler()
  {
    return $this->rootReconciler;
  }
  
  public function setSyncer($syncer)
  {
    $this->syncer = $syncer;
  }
  
  public function getSyncer()
  {
    return $this->syncer;
  }
}


class_alias(ConfigManagementConfigSyncDeploymentState::class, 'Google_Service_GKEHub_ConfigManagementConfigSyncDeploymentState');
