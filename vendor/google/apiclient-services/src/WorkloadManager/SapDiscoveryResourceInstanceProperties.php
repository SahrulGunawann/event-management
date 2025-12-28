<?php


namespace Google\Service\WorkloadManager;

class SapDiscoveryResourceInstanceProperties extends \Google\Collection
{
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_UNSPECIFIED = 'INSTANCE_ROLE_UNSPECIFIED';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_ASCS = 'INSTANCE_ROLE_ASCS';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_ERS = 'INSTANCE_ROLE_ERS';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_APP_SERVER = 'INSTANCE_ROLE_APP_SERVER';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_DATABASE = 'INSTANCE_ROLE_DATABASE';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_ASCS_ERS = 'INSTANCE_ROLE_ASCS_ERS';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_ASCS_APP_SERVER = 'INSTANCE_ROLE_ASCS_APP_SERVER';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_ASCS_DATABASE = 'INSTANCE_ROLE_ASCS_DATABASE';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_ERS_APP_SERVER = 'INSTANCE_ROLE_ERS_APP_SERVER';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_ERS_DATABASE = 'INSTANCE_ROLE_ERS_DATABASE';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_APP_SERVER_DATABASE = 'INSTANCE_ROLE_APP_SERVER_DATABASE';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_ASCS_ERS_APP_SERVER = 'INSTANCE_ROLE_ASCS_ERS_APP_SERVER';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_ASCS_ERS_DATABASE = 'INSTANCE_ROLE_ASCS_ERS_DATABASE';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_ASCS_APP_SERVER_DATABASE = 'INSTANCE_ROLE_ASCS_APP_SERVER_DATABASE';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_ERS_APP_SERVER_DATABASE = 'INSTANCE_ROLE_ERS_APP_SERVER_DATABASE';
  
  public const INSTANCE_ROLE_INSTANCE_ROLE_ASCS_ERS_APP_SERVER_DATABASE = 'INSTANCE_ROLE_ASCS_ERS_APP_SERVER_DATABASE';
  protected $collection_key = 'diskMounts';
  protected $appInstancesType = SapDiscoveryResourceInstancePropertiesAppInstance::class;
  protected $appInstancesDataType = 'array';
  
  public $clusterInstances;
  protected $diskMountsType = SapDiscoveryResourceInstancePropertiesDiskMount::class;
  protected $diskMountsDataType = 'array';
  
  public $instanceNumber;
  
  public $instanceRole;
  
  public $isDrSite;
  protected $osKernelVersionType = SapDiscoveryResourceInstancePropertiesKernelVersion::class;
  protected $osKernelVersionDataType = '';
  
  public $virtualHostname;

  
  public function setAppInstances($appInstances)
  {
    $this->appInstances = $appInstances;
  }
  
  public function getAppInstances()
  {
    return $this->appInstances;
  }
  
  public function setClusterInstances($clusterInstances)
  {
    $this->clusterInstances = $clusterInstances;
  }
  
  public function getClusterInstances()
  {
    return $this->clusterInstances;
  }
  
  public function setDiskMounts($diskMounts)
  {
    $this->diskMounts = $diskMounts;
  }
  
  public function getDiskMounts()
  {
    return $this->diskMounts;
  }
  
  public function setInstanceNumber($instanceNumber)
  {
    $this->instanceNumber = $instanceNumber;
  }
  
  public function getInstanceNumber()
  {
    return $this->instanceNumber;
  }
  
  public function setInstanceRole($instanceRole)
  {
    $this->instanceRole = $instanceRole;
  }
  
  public function getInstanceRole()
  {
    return $this->instanceRole;
  }
  
  public function setIsDrSite($isDrSite)
  {
    $this->isDrSite = $isDrSite;
  }
  
  public function getIsDrSite()
  {
    return $this->isDrSite;
  }
  
  public function setOsKernelVersion(SapDiscoveryResourceInstancePropertiesKernelVersion $osKernelVersion)
  {
    $this->osKernelVersion = $osKernelVersion;
  }
  
  public function getOsKernelVersion()
  {
    return $this->osKernelVersion;
  }
  
  public function setVirtualHostname($virtualHostname)
  {
    $this->virtualHostname = $virtualHostname;
  }
  
  public function getVirtualHostname()
  {
    return $this->virtualHostname;
  }
}


class_alias(SapDiscoveryResourceInstanceProperties::class, 'Google_Service_WorkloadManager_SapDiscoveryResourceInstanceProperties');
