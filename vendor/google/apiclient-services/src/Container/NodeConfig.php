<?php


namespace Google\Service\Container;

class NodeConfig extends \Google\Collection
{
  
  public const EFFECTIVE_CGROUP_MODE_EFFECTIVE_CGROUP_MODE_UNSPECIFIED = 'EFFECTIVE_CGROUP_MODE_UNSPECIFIED';
  
  public const EFFECTIVE_CGROUP_MODE_EFFECTIVE_CGROUP_MODE_V1 = 'EFFECTIVE_CGROUP_MODE_V1';
  
  public const EFFECTIVE_CGROUP_MODE_EFFECTIVE_CGROUP_MODE_V2 = 'EFFECTIVE_CGROUP_MODE_V2';
  
  public const LOCAL_SSD_ENCRYPTION_MODE_LOCAL_SSD_ENCRYPTION_MODE_UNSPECIFIED = 'LOCAL_SSD_ENCRYPTION_MODE_UNSPECIFIED';
  
  public const LOCAL_SSD_ENCRYPTION_MODE_STANDARD_ENCRYPTION = 'STANDARD_ENCRYPTION';
  
  public const LOCAL_SSD_ENCRYPTION_MODE_EPHEMERAL_KEY_ENCRYPTION = 'EPHEMERAL_KEY_ENCRYPTION';
  protected $collection_key = 'taints';
  protected $acceleratorsType = AcceleratorConfig::class;
  protected $acceleratorsDataType = 'array';
  protected $advancedMachineFeaturesType = AdvancedMachineFeatures::class;
  protected $advancedMachineFeaturesDataType = '';
  protected $bootDiskType = BootDisk::class;
  protected $bootDiskDataType = '';
  
  public $bootDiskKmsKey;
  protected $confidentialNodesType = ConfidentialNodes::class;
  protected $confidentialNodesDataType = '';
  protected $containerdConfigType = ContainerdConfig::class;
  protected $containerdConfigDataType = '';
  
  public $diskSizeGb;
  
  public $diskType;
  
  public $effectiveCgroupMode;
  
  public $enableConfidentialStorage;
  protected $ephemeralStorageLocalSsdConfigType = EphemeralStorageLocalSsdConfig::class;
  protected $ephemeralStorageLocalSsdConfigDataType = '';
  protected $fastSocketType = FastSocket::class;
  protected $fastSocketDataType = '';
  
  public $flexStart;
  protected $gcfsConfigType = GcfsConfig::class;
  protected $gcfsConfigDataType = '';
  protected $gvnicType = VirtualNIC::class;
  protected $gvnicDataType = '';
  
  public $imageType;
  protected $kubeletConfigType = NodeKubeletConfig::class;
  protected $kubeletConfigDataType = '';
  
  public $labels;
  protected $linuxNodeConfigType = LinuxNodeConfig::class;
  protected $linuxNodeConfigDataType = '';
  protected $localNvmeSsdBlockConfigType = LocalNvmeSsdBlockConfig::class;
  protected $localNvmeSsdBlockConfigDataType = '';
  
  public $localSsdCount;
  
  public $localSsdEncryptionMode;
  protected $loggingConfigType = NodePoolLoggingConfig::class;
  protected $loggingConfigDataType = '';
  
  public $machineType;
  
  public $maxRunDuration;
  
  public $metadata;
  
  public $minCpuPlatform;
  
  public $nodeGroup;
  
  public $oauthScopes;
  
  public $preemptible;
  protected $reservationAffinityType = ReservationAffinity::class;
  protected $reservationAffinityDataType = '';
  
  public $resourceLabels;
  protected $resourceManagerTagsType = ResourceManagerTags::class;
  protected $resourceManagerTagsDataType = '';
  protected $sandboxConfigType = SandboxConfig::class;
  protected $sandboxConfigDataType = '';
  protected $secondaryBootDiskUpdateStrategyType = SecondaryBootDiskUpdateStrategy::class;
  protected $secondaryBootDiskUpdateStrategyDataType = '';
  protected $secondaryBootDisksType = SecondaryBootDisk::class;
  protected $secondaryBootDisksDataType = 'array';
  
  public $serviceAccount;
  protected $shieldedInstanceConfigType = ShieldedInstanceConfig::class;
  protected $shieldedInstanceConfigDataType = '';
  protected $soleTenantConfigType = SoleTenantConfig::class;
  protected $soleTenantConfigDataType = '';
  
  public $spot;
  
  public $storagePools;
  
  public $tags;
  protected $taintsType = NodeTaint::class;
  protected $taintsDataType = 'array';
  protected $windowsNodeConfigType = WindowsNodeConfig::class;
  protected $windowsNodeConfigDataType = '';
  protected $workloadMetadataConfigType = WorkloadMetadataConfig::class;
  protected $workloadMetadataConfigDataType = '';

  
  public function setAccelerators($accelerators)
  {
    $this->accelerators = $accelerators;
  }
  
  public function getAccelerators()
  {
    return $this->accelerators;
  }
  
  public function setAdvancedMachineFeatures(AdvancedMachineFeatures $advancedMachineFeatures)
  {
    $this->advancedMachineFeatures = $advancedMachineFeatures;
  }
  
  public function getAdvancedMachineFeatures()
  {
    return $this->advancedMachineFeatures;
  }
  
  public function setBootDisk(BootDisk $bootDisk)
  {
    $this->bootDisk = $bootDisk;
  }
  
  public function getBootDisk()
  {
    return $this->bootDisk;
  }
  
  public function setBootDiskKmsKey($bootDiskKmsKey)
  {
    $this->bootDiskKmsKey = $bootDiskKmsKey;
  }
  
  public function getBootDiskKmsKey()
  {
    return $this->bootDiskKmsKey;
  }
  
  public function setConfidentialNodes(ConfidentialNodes $confidentialNodes)
  {
    $this->confidentialNodes = $confidentialNodes;
  }
  
  public function getConfidentialNodes()
  {
    return $this->confidentialNodes;
  }
  
  public function setContainerdConfig(ContainerdConfig $containerdConfig)
  {
    $this->containerdConfig = $containerdConfig;
  }
  
  public function getContainerdConfig()
  {
    return $this->containerdConfig;
  }
  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setDiskType($diskType)
  {
    $this->diskType = $diskType;
  }
  
  public function getDiskType()
  {
    return $this->diskType;
  }
  
  public function setEffectiveCgroupMode($effectiveCgroupMode)
  {
    $this->effectiveCgroupMode = $effectiveCgroupMode;
  }
  
  public function getEffectiveCgroupMode()
  {
    return $this->effectiveCgroupMode;
  }
  
  public function setEnableConfidentialStorage($enableConfidentialStorage)
  {
    $this->enableConfidentialStorage = $enableConfidentialStorage;
  }
  
  public function getEnableConfidentialStorage()
  {
    return $this->enableConfidentialStorage;
  }
  
  public function setEphemeralStorageLocalSsdConfig(EphemeralStorageLocalSsdConfig $ephemeralStorageLocalSsdConfig)
  {
    $this->ephemeralStorageLocalSsdConfig = $ephemeralStorageLocalSsdConfig;
  }
  
  public function getEphemeralStorageLocalSsdConfig()
  {
    return $this->ephemeralStorageLocalSsdConfig;
  }
  
  public function setFastSocket(FastSocket $fastSocket)
  {
    $this->fastSocket = $fastSocket;
  }
  
  public function getFastSocket()
  {
    return $this->fastSocket;
  }
  
  public function setFlexStart($flexStart)
  {
    $this->flexStart = $flexStart;
  }
  
  public function getFlexStart()
  {
    return $this->flexStart;
  }
  
  public function setGcfsConfig(GcfsConfig $gcfsConfig)
  {
    $this->gcfsConfig = $gcfsConfig;
  }
  
  public function getGcfsConfig()
  {
    return $this->gcfsConfig;
  }
  
  public function setGvnic(VirtualNIC $gvnic)
  {
    $this->gvnic = $gvnic;
  }
  
  public function getGvnic()
  {
    return $this->gvnic;
  }
  
  public function setImageType($imageType)
  {
    $this->imageType = $imageType;
  }
  
  public function getImageType()
  {
    return $this->imageType;
  }
  
  public function setKubeletConfig(NodeKubeletConfig $kubeletConfig)
  {
    $this->kubeletConfig = $kubeletConfig;
  }
  
  public function getKubeletConfig()
  {
    return $this->kubeletConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLinuxNodeConfig(LinuxNodeConfig $linuxNodeConfig)
  {
    $this->linuxNodeConfig = $linuxNodeConfig;
  }
  
  public function getLinuxNodeConfig()
  {
    return $this->linuxNodeConfig;
  }
  
  public function setLocalNvmeSsdBlockConfig(LocalNvmeSsdBlockConfig $localNvmeSsdBlockConfig)
  {
    $this->localNvmeSsdBlockConfig = $localNvmeSsdBlockConfig;
  }
  
  public function getLocalNvmeSsdBlockConfig()
  {
    return $this->localNvmeSsdBlockConfig;
  }
  
  public function setLocalSsdCount($localSsdCount)
  {
    $this->localSsdCount = $localSsdCount;
  }
  
  public function getLocalSsdCount()
  {
    return $this->localSsdCount;
  }
  
  public function setLocalSsdEncryptionMode($localSsdEncryptionMode)
  {
    $this->localSsdEncryptionMode = $localSsdEncryptionMode;
  }
  
  public function getLocalSsdEncryptionMode()
  {
    return $this->localSsdEncryptionMode;
  }
  
  public function setLoggingConfig(NodePoolLoggingConfig $loggingConfig)
  {
    $this->loggingConfig = $loggingConfig;
  }
  
  public function getLoggingConfig()
  {
    return $this->loggingConfig;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setMaxRunDuration($maxRunDuration)
  {
    $this->maxRunDuration = $maxRunDuration;
  }
  
  public function getMaxRunDuration()
  {
    return $this->maxRunDuration;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMinCpuPlatform($minCpuPlatform)
  {
    $this->minCpuPlatform = $minCpuPlatform;
  }
  
  public function getMinCpuPlatform()
  {
    return $this->minCpuPlatform;
  }
  
  public function setNodeGroup($nodeGroup)
  {
    $this->nodeGroup = $nodeGroup;
  }
  
  public function getNodeGroup()
  {
    return $this->nodeGroup;
  }
  
  public function setOauthScopes($oauthScopes)
  {
    $this->oauthScopes = $oauthScopes;
  }
  
  public function getOauthScopes()
  {
    return $this->oauthScopes;
  }
  
  public function setPreemptible($preemptible)
  {
    $this->preemptible = $preemptible;
  }
  
  public function getPreemptible()
  {
    return $this->preemptible;
  }
  
  public function setReservationAffinity(ReservationAffinity $reservationAffinity)
  {
    $this->reservationAffinity = $reservationAffinity;
  }
  
  public function getReservationAffinity()
  {
    return $this->reservationAffinity;
  }
  
  public function setResourceLabels($resourceLabels)
  {
    $this->resourceLabels = $resourceLabels;
  }
  
  public function getResourceLabels()
  {
    return $this->resourceLabels;
  }
  
  public function setResourceManagerTags(ResourceManagerTags $resourceManagerTags)
  {
    $this->resourceManagerTags = $resourceManagerTags;
  }
  
  public function getResourceManagerTags()
  {
    return $this->resourceManagerTags;
  }
  
  public function setSandboxConfig(SandboxConfig $sandboxConfig)
  {
    $this->sandboxConfig = $sandboxConfig;
  }
  
  public function getSandboxConfig()
  {
    return $this->sandboxConfig;
  }
  
  public function setSecondaryBootDiskUpdateStrategy(SecondaryBootDiskUpdateStrategy $secondaryBootDiskUpdateStrategy)
  {
    $this->secondaryBootDiskUpdateStrategy = $secondaryBootDiskUpdateStrategy;
  }
  
  public function getSecondaryBootDiskUpdateStrategy()
  {
    return $this->secondaryBootDiskUpdateStrategy;
  }
  
  public function setSecondaryBootDisks($secondaryBootDisks)
  {
    $this->secondaryBootDisks = $secondaryBootDisks;
  }
  
  public function getSecondaryBootDisks()
  {
    return $this->secondaryBootDisks;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setShieldedInstanceConfig(ShieldedInstanceConfig $shieldedInstanceConfig)
  {
    $this->shieldedInstanceConfig = $shieldedInstanceConfig;
  }
  
  public function getShieldedInstanceConfig()
  {
    return $this->shieldedInstanceConfig;
  }
  
  public function setSoleTenantConfig(SoleTenantConfig $soleTenantConfig)
  {
    $this->soleTenantConfig = $soleTenantConfig;
  }
  
  public function getSoleTenantConfig()
  {
    return $this->soleTenantConfig;
  }
  
  public function setSpot($spot)
  {
    $this->spot = $spot;
  }
  
  public function getSpot()
  {
    return $this->spot;
  }
  
  public function setStoragePools($storagePools)
  {
    $this->storagePools = $storagePools;
  }
  
  public function getStoragePools()
  {
    return $this->storagePools;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setTaints($taints)
  {
    $this->taints = $taints;
  }
  
  public function getTaints()
  {
    return $this->taints;
  }
  
  public function setWindowsNodeConfig(WindowsNodeConfig $windowsNodeConfig)
  {
    $this->windowsNodeConfig = $windowsNodeConfig;
  }
  
  public function getWindowsNodeConfig()
  {
    return $this->windowsNodeConfig;
  }
  
  public function setWorkloadMetadataConfig(WorkloadMetadataConfig $workloadMetadataConfig)
  {
    $this->workloadMetadataConfig = $workloadMetadataConfig;
  }
  
  public function getWorkloadMetadataConfig()
  {
    return $this->workloadMetadataConfig;
  }
}


class_alias(NodeConfig::class, 'Google_Service_Container_NodeConfig');
