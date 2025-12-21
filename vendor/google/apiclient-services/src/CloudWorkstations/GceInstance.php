<?php


namespace Google\Service\CloudWorkstations;

class GceInstance extends \Google\Collection
{
  protected $collection_key = 'tags';
  protected $acceleratorsType = Accelerator::class;
  protected $acceleratorsDataType = 'array';
  protected $boostConfigsType = BoostConfig::class;
  protected $boostConfigsDataType = 'array';
  
  public $bootDiskSizeGb;
  protected $confidentialInstanceConfigType = GceConfidentialInstanceConfig::class;
  protected $confidentialInstanceConfigDataType = '';
  
  public $disablePublicIpAddresses;
  
  public $disableSsh;
  
  public $enableNestedVirtualization;
  
  public $machineType;
  
  public $poolSize;
  
  public $pooledInstances;
  
  public $serviceAccount;
  
  public $serviceAccountScopes;
  protected $shieldedInstanceConfigType = GceShieldedInstanceConfig::class;
  protected $shieldedInstanceConfigDataType = '';
  
  public $startupScriptUri;
  
  public $tags;
  
  public $vmTags;

  
  public function setAccelerators($accelerators)
  {
    $this->accelerators = $accelerators;
  }
  
  public function getAccelerators()
  {
    return $this->accelerators;
  }
  
  public function setBoostConfigs($boostConfigs)
  {
    $this->boostConfigs = $boostConfigs;
  }
  
  public function getBoostConfigs()
  {
    return $this->boostConfigs;
  }
  
  public function setBootDiskSizeGb($bootDiskSizeGb)
  {
    $this->bootDiskSizeGb = $bootDiskSizeGb;
  }
  
  public function getBootDiskSizeGb()
  {
    return $this->bootDiskSizeGb;
  }
  
  public function setConfidentialInstanceConfig(GceConfidentialInstanceConfig $confidentialInstanceConfig)
  {
    $this->confidentialInstanceConfig = $confidentialInstanceConfig;
  }
  
  public function getConfidentialInstanceConfig()
  {
    return $this->confidentialInstanceConfig;
  }
  
  public function setDisablePublicIpAddresses($disablePublicIpAddresses)
  {
    $this->disablePublicIpAddresses = $disablePublicIpAddresses;
  }
  
  public function getDisablePublicIpAddresses()
  {
    return $this->disablePublicIpAddresses;
  }
  
  public function setDisableSsh($disableSsh)
  {
    $this->disableSsh = $disableSsh;
  }
  
  public function getDisableSsh()
  {
    return $this->disableSsh;
  }
  
  public function setEnableNestedVirtualization($enableNestedVirtualization)
  {
    $this->enableNestedVirtualization = $enableNestedVirtualization;
  }
  
  public function getEnableNestedVirtualization()
  {
    return $this->enableNestedVirtualization;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setPoolSize($poolSize)
  {
    $this->poolSize = $poolSize;
  }
  
  public function getPoolSize()
  {
    return $this->poolSize;
  }
  
  public function setPooledInstances($pooledInstances)
  {
    $this->pooledInstances = $pooledInstances;
  }
  
  public function getPooledInstances()
  {
    return $this->pooledInstances;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setServiceAccountScopes($serviceAccountScopes)
  {
    $this->serviceAccountScopes = $serviceAccountScopes;
  }
  
  public function getServiceAccountScopes()
  {
    return $this->serviceAccountScopes;
  }
  
  public function setShieldedInstanceConfig(GceShieldedInstanceConfig $shieldedInstanceConfig)
  {
    $this->shieldedInstanceConfig = $shieldedInstanceConfig;
  }
  
  public function getShieldedInstanceConfig()
  {
    return $this->shieldedInstanceConfig;
  }
  
  public function setStartupScriptUri($startupScriptUri)
  {
    $this->startupScriptUri = $startupScriptUri;
  }
  
  public function getStartupScriptUri()
  {
    return $this->startupScriptUri;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setVmTags($vmTags)
  {
    $this->vmTags = $vmTags;
  }
  
  public function getVmTags()
  {
    return $this->vmTags;
  }
}


class_alias(GceInstance::class, 'Google_Service_CloudWorkstations_GceInstance');
