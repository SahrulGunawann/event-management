<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PersistentResource extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_REBOOTING = 'REBOOTING';
  
  public const STATE_UPDATING = 'UPDATING';
  protected $collection_key = 'resourcePools';
  
  public $createTime;
  
  public $displayName;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  
  public $labels;
  
  public $name;
  
  public $network;
  protected $pscInterfaceConfigType = GoogleCloudAiplatformV1PscInterfaceConfig::class;
  protected $pscInterfaceConfigDataType = '';
  
  public $reservedIpRanges;
  protected $resourcePoolsType = GoogleCloudAiplatformV1ResourcePool::class;
  protected $resourcePoolsDataType = 'array';
  protected $resourceRuntimeType = GoogleCloudAiplatformV1ResourceRuntime::class;
  protected $resourceRuntimeDataType = '';
  protected $resourceRuntimeSpecType = GoogleCloudAiplatformV1ResourceRuntimeSpec::class;
  protected $resourceRuntimeSpecDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $startTime;
  
  public $state;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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
  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPscInterfaceConfig(GoogleCloudAiplatformV1PscInterfaceConfig $pscInterfaceConfig)
  {
    $this->pscInterfaceConfig = $pscInterfaceConfig;
  }
  
  public function getPscInterfaceConfig()
  {
    return $this->pscInterfaceConfig;
  }
  
  public function setReservedIpRanges($reservedIpRanges)
  {
    $this->reservedIpRanges = $reservedIpRanges;
  }
  
  public function getReservedIpRanges()
  {
    return $this->reservedIpRanges;
  }
  
  public function setResourcePools($resourcePools)
  {
    $this->resourcePools = $resourcePools;
  }
  
  public function getResourcePools()
  {
    return $this->resourcePools;
  }
  
  public function setResourceRuntime(GoogleCloudAiplatformV1ResourceRuntime $resourceRuntime)
  {
    $this->resourceRuntime = $resourceRuntime;
  }
  
  public function getResourceRuntime()
  {
    return $this->resourceRuntime;
  }
  
  public function setResourceRuntimeSpec(GoogleCloudAiplatformV1ResourceRuntimeSpec $resourceRuntimeSpec)
  {
    $this->resourceRuntimeSpec = $resourceRuntimeSpec;
  }
  
  public function getResourceRuntimeSpec()
  {
    return $this->resourceRuntimeSpec;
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
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudAiplatformV1PersistentResource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PersistentResource');
