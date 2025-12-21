<?php


namespace Google\Service\Dataproc;

class InstanceGroupConfig extends \Google\Collection
{
  
  public const PREEMPTIBILITY_PREEMPTIBILITY_UNSPECIFIED = 'PREEMPTIBILITY_UNSPECIFIED';
  
  public const PREEMPTIBILITY_NON_PREEMPTIBLE = 'NON_PREEMPTIBLE';
  
  public const PREEMPTIBILITY_PREEMPTIBLE = 'PREEMPTIBLE';
  
  public const PREEMPTIBILITY_SPOT = 'SPOT';
  protected $collection_key = 'instanceReferences';
  protected $acceleratorsType = AcceleratorConfig::class;
  protected $acceleratorsDataType = 'array';
  protected $diskConfigType = DiskConfig::class;
  protected $diskConfigDataType = '';
  
  public $imageUri;
  protected $instanceFlexibilityPolicyType = InstanceFlexibilityPolicy::class;
  protected $instanceFlexibilityPolicyDataType = '';
  
  public $instanceNames;
  protected $instanceReferencesType = InstanceReference::class;
  protected $instanceReferencesDataType = 'array';
  
  public $isPreemptible;
  
  public $machineTypeUri;
  protected $managedGroupConfigType = ManagedGroupConfig::class;
  protected $managedGroupConfigDataType = '';
  
  public $minCpuPlatform;
  
  public $minNumInstances;
  
  public $numInstances;
  
  public $preemptibility;
  protected $startupConfigType = StartupConfig::class;
  protected $startupConfigDataType = '';

  
  public function setAccelerators($accelerators)
  {
    $this->accelerators = $accelerators;
  }
  
  public function getAccelerators()
  {
    return $this->accelerators;
  }
  
  public function setDiskConfig(DiskConfig $diskConfig)
  {
    $this->diskConfig = $diskConfig;
  }
  
  public function getDiskConfig()
  {
    return $this->diskConfig;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
  
  public function setInstanceFlexibilityPolicy(InstanceFlexibilityPolicy $instanceFlexibilityPolicy)
  {
    $this->instanceFlexibilityPolicy = $instanceFlexibilityPolicy;
  }
  
  public function getInstanceFlexibilityPolicy()
  {
    return $this->instanceFlexibilityPolicy;
  }
  
  public function setInstanceNames($instanceNames)
  {
    $this->instanceNames = $instanceNames;
  }
  
  public function getInstanceNames()
  {
    return $this->instanceNames;
  }
  
  public function setInstanceReferences($instanceReferences)
  {
    $this->instanceReferences = $instanceReferences;
  }
  
  public function getInstanceReferences()
  {
    return $this->instanceReferences;
  }
  
  public function setIsPreemptible($isPreemptible)
  {
    $this->isPreemptible = $isPreemptible;
  }
  
  public function getIsPreemptible()
  {
    return $this->isPreemptible;
  }
  
  public function setMachineTypeUri($machineTypeUri)
  {
    $this->machineTypeUri = $machineTypeUri;
  }
  
  public function getMachineTypeUri()
  {
    return $this->machineTypeUri;
  }
  
  public function setManagedGroupConfig(ManagedGroupConfig $managedGroupConfig)
  {
    $this->managedGroupConfig = $managedGroupConfig;
  }
  
  public function getManagedGroupConfig()
  {
    return $this->managedGroupConfig;
  }
  
  public function setMinCpuPlatform($minCpuPlatform)
  {
    $this->minCpuPlatform = $minCpuPlatform;
  }
  
  public function getMinCpuPlatform()
  {
    return $this->minCpuPlatform;
  }
  
  public function setMinNumInstances($minNumInstances)
  {
    $this->minNumInstances = $minNumInstances;
  }
  
  public function getMinNumInstances()
  {
    return $this->minNumInstances;
  }
  
  public function setNumInstances($numInstances)
  {
    $this->numInstances = $numInstances;
  }
  
  public function getNumInstances()
  {
    return $this->numInstances;
  }
  
  public function setPreemptibility($preemptibility)
  {
    $this->preemptibility = $preemptibility;
  }
  
  public function getPreemptibility()
  {
    return $this->preemptibility;
  }
  
  public function setStartupConfig(StartupConfig $startupConfig)
  {
    $this->startupConfig = $startupConfig;
  }
  
  public function getStartupConfig()
  {
    return $this->startupConfig;
  }
}


class_alias(InstanceGroupConfig::class, 'Google_Service_Dataproc_InstanceGroupConfig');
