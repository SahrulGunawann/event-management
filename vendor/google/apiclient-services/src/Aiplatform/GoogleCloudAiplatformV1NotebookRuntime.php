<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NotebookRuntime extends \Google\Collection
{
  
  public const HEALTH_STATE_HEALTH_STATE_UNSPECIFIED = 'HEALTH_STATE_UNSPECIFIED';
  
  public const HEALTH_STATE_HEALTHY = 'HEALTHY';
  
  public const HEALTH_STATE_UNHEALTHY = 'UNHEALTHY';
  
  public const NOTEBOOK_RUNTIME_TYPE_NOTEBOOK_RUNTIME_TYPE_UNSPECIFIED = 'NOTEBOOK_RUNTIME_TYPE_UNSPECIFIED';
  
  public const NOTEBOOK_RUNTIME_TYPE_USER_DEFINED = 'USER_DEFINED';
  
  public const NOTEBOOK_RUNTIME_TYPE_ONE_CLICK = 'ONE_CLICK';
  
  public const RUNTIME_STATE_RUNTIME_STATE_UNSPECIFIED = 'RUNTIME_STATE_UNSPECIFIED';
  
  public const RUNTIME_STATE_RUNNING = 'RUNNING';
  
  public const RUNTIME_STATE_BEING_STARTED = 'BEING_STARTED';
  
  public const RUNTIME_STATE_BEING_STOPPED = 'BEING_STOPPED';
  
  public const RUNTIME_STATE_STOPPED = 'STOPPED';
  
  public const RUNTIME_STATE_BEING_UPGRADED = 'BEING_UPGRADED';
  
  public const RUNTIME_STATE_ERROR = 'ERROR';
  
  public const RUNTIME_STATE_INVALID = 'INVALID';
  protected $collection_key = 'networkTags';
  
  public $createTime;
  protected $dataPersistentDiskSpecType = GoogleCloudAiplatformV1PersistentDiskSpec::class;
  protected $dataPersistentDiskSpecDataType = '';
  
  public $description;
  
  public $displayName;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  protected $eucConfigType = GoogleCloudAiplatformV1NotebookEucConfig::class;
  protected $eucConfigDataType = '';
  
  public $expirationTime;
  
  public $healthState;
  protected $idleShutdownConfigType = GoogleCloudAiplatformV1NotebookIdleShutdownConfig::class;
  protected $idleShutdownConfigDataType = '';
  
  public $isUpgradable;
  
  public $labels;
  protected $machineSpecType = GoogleCloudAiplatformV1MachineSpec::class;
  protected $machineSpecDataType = '';
  
  public $name;
  protected $networkSpecType = GoogleCloudAiplatformV1NetworkSpec::class;
  protected $networkSpecDataType = '';
  
  public $networkTags;
  protected $notebookRuntimeTemplateRefType = GoogleCloudAiplatformV1NotebookRuntimeTemplateRef::class;
  protected $notebookRuntimeTemplateRefDataType = '';
  
  public $notebookRuntimeType;
  
  public $proxyUri;
  protected $reservationAffinityType = GoogleCloudAiplatformV1NotebookReservationAffinity::class;
  protected $reservationAffinityDataType = '';
  
  public $runtimeState;
  
  public $runtimeUser;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $serviceAccount;
  protected $shieldedVmConfigType = GoogleCloudAiplatformV1ShieldedVmConfig::class;
  protected $shieldedVmConfigDataType = '';
  protected $softwareConfigType = GoogleCloudAiplatformV1NotebookSoftwareConfig::class;
  protected $softwareConfigDataType = '';
  
  public $updateTime;
  
  public $version;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataPersistentDiskSpec(GoogleCloudAiplatformV1PersistentDiskSpec $dataPersistentDiskSpec)
  {
    $this->dataPersistentDiskSpec = $dataPersistentDiskSpec;
  }
  
  public function getDataPersistentDiskSpec()
  {
    return $this->dataPersistentDiskSpec;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEncryptionSpec(GoogleCloudAiplatformV1EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
  }
  
  public function setEucConfig(GoogleCloudAiplatformV1NotebookEucConfig $eucConfig)
  {
    $this->eucConfig = $eucConfig;
  }
  
  public function getEucConfig()
  {
    return $this->eucConfig;
  }
  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  
  public function setHealthState($healthState)
  {
    $this->healthState = $healthState;
  }
  
  public function getHealthState()
  {
    return $this->healthState;
  }
  
  public function setIdleShutdownConfig(GoogleCloudAiplatformV1NotebookIdleShutdownConfig $idleShutdownConfig)
  {
    $this->idleShutdownConfig = $idleShutdownConfig;
  }
  
  public function getIdleShutdownConfig()
  {
    return $this->idleShutdownConfig;
  }
  
  public function setIsUpgradable($isUpgradable)
  {
    $this->isUpgradable = $isUpgradable;
  }
  
  public function getIsUpgradable()
  {
    return $this->isUpgradable;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMachineSpec(GoogleCloudAiplatformV1MachineSpec $machineSpec)
  {
    $this->machineSpec = $machineSpec;
  }
  
  public function getMachineSpec()
  {
    return $this->machineSpec;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkSpec(GoogleCloudAiplatformV1NetworkSpec $networkSpec)
  {
    $this->networkSpec = $networkSpec;
  }
  
  public function getNetworkSpec()
  {
    return $this->networkSpec;
  }
  
  public function setNetworkTags($networkTags)
  {
    $this->networkTags = $networkTags;
  }
  
  public function getNetworkTags()
  {
    return $this->networkTags;
  }
  
  public function setNotebookRuntimeTemplateRef(GoogleCloudAiplatformV1NotebookRuntimeTemplateRef $notebookRuntimeTemplateRef)
  {
    $this->notebookRuntimeTemplateRef = $notebookRuntimeTemplateRef;
  }
  
  public function getNotebookRuntimeTemplateRef()
  {
    return $this->notebookRuntimeTemplateRef;
  }
  
  public function setNotebookRuntimeType($notebookRuntimeType)
  {
    $this->notebookRuntimeType = $notebookRuntimeType;
  }
  
  public function getNotebookRuntimeType()
  {
    return $this->notebookRuntimeType;
  }
  
  public function setProxyUri($proxyUri)
  {
    $this->proxyUri = $proxyUri;
  }
  
  public function getProxyUri()
  {
    return $this->proxyUri;
  }
  
  public function setReservationAffinity(GoogleCloudAiplatformV1NotebookReservationAffinity $reservationAffinity)
  {
    $this->reservationAffinity = $reservationAffinity;
  }
  
  public function getReservationAffinity()
  {
    return $this->reservationAffinity;
  }
  
  public function setRuntimeState($runtimeState)
  {
    $this->runtimeState = $runtimeState;
  }
  
  public function getRuntimeState()
  {
    return $this->runtimeState;
  }
  
  public function setRuntimeUser($runtimeUser)
  {
    $this->runtimeUser = $runtimeUser;
  }
  
  public function getRuntimeUser()
  {
    return $this->runtimeUser;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setShieldedVmConfig(GoogleCloudAiplatformV1ShieldedVmConfig $shieldedVmConfig)
  {
    $this->shieldedVmConfig = $shieldedVmConfig;
  }
  
  public function getShieldedVmConfig()
  {
    return $this->shieldedVmConfig;
  }
  
  public function setSoftwareConfig(GoogleCloudAiplatformV1NotebookSoftwareConfig $softwareConfig)
  {
    $this->softwareConfig = $softwareConfig;
  }
  
  public function getSoftwareConfig()
  {
    return $this->softwareConfig;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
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


class_alias(GoogleCloudAiplatformV1NotebookRuntime::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NotebookRuntime');
