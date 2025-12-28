<?php


namespace Google\Service\GKEHub;

class ConfigManagementSpec extends \Google\Model
{
  
  public const MANAGEMENT_MANAGEMENT_UNSPECIFIED = 'MANAGEMENT_UNSPECIFIED';
  
  public const MANAGEMENT_MANAGEMENT_AUTOMATIC = 'MANAGEMENT_AUTOMATIC';
  
  public const MANAGEMENT_MANAGEMENT_MANUAL = 'MANAGEMENT_MANUAL';
  protected $binauthzType = ConfigManagementBinauthzConfig::class;
  protected $binauthzDataType = '';
  
  public $cluster;
  protected $configSyncType = ConfigManagementConfigSync::class;
  protected $configSyncDataType = '';
  protected $hierarchyControllerType = ConfigManagementHierarchyControllerConfig::class;
  protected $hierarchyControllerDataType = '';
  
  public $management;
  protected $policyControllerType = ConfigManagementPolicyController::class;
  protected $policyControllerDataType = '';
  
  public $version;

  
  public function setBinauthz(ConfigManagementBinauthzConfig $binauthz)
  {
    $this->binauthz = $binauthz;
  }
  
  public function getBinauthz()
  {
    return $this->binauthz;
  }
  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setConfigSync(ConfigManagementConfigSync $configSync)
  {
    $this->configSync = $configSync;
  }
  
  public function getConfigSync()
  {
    return $this->configSync;
  }
  
  public function setHierarchyController(ConfigManagementHierarchyControllerConfig $hierarchyController)
  {
    $this->hierarchyController = $hierarchyController;
  }
  
  public function getHierarchyController()
  {
    return $this->hierarchyController;
  }
  
  public function setManagement($management)
  {
    $this->management = $management;
  }
  
  public function getManagement()
  {
    return $this->management;
  }
  
  public function setPolicyController(ConfigManagementPolicyController $policyController)
  {
    $this->policyController = $policyController;
  }
  
  public function getPolicyController()
  {
    return $this->policyController;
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


class_alias(ConfigManagementSpec::class, 'Google_Service_GKEHub_ConfigManagementSpec');
