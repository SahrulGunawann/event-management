<?php


namespace Google\Service\GKEHub;

class ConfigManagementConfigSyncVersion extends \Google\Model
{
  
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


class_alias(ConfigManagementConfigSyncVersion::class, 'Google_Service_GKEHub_ConfigManagementConfigSyncVersion');
