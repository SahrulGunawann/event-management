<?php


namespace Google\Service\CloudAlloyDBAdmin;

class Instance extends \Google\Collection
{
  
  public const ACTIVATION_POLICY_ACTIVATION_POLICY_UNSPECIFIED = 'ACTIVATION_POLICY_UNSPECIFIED';
  
  public const ACTIVATION_POLICY_ALWAYS = 'ALWAYS';
  
  public const ACTIVATION_POLICY_NEVER = 'NEVER';
  
  public const AVAILABILITY_TYPE_AVAILABILITY_TYPE_UNSPECIFIED = 'AVAILABILITY_TYPE_UNSPECIFIED';
  
  public const AVAILABILITY_TYPE_ZONAL = 'ZONAL';
  
  public const AVAILABILITY_TYPE_REGIONAL = 'REGIONAL';
  
  public const INSTANCE_TYPE_INSTANCE_TYPE_UNSPECIFIED = 'INSTANCE_TYPE_UNSPECIFIED';
  
  public const INSTANCE_TYPE_PRIMARY = 'PRIMARY';
  
  public const INSTANCE_TYPE_READ_POOL = 'READ_POOL';
  
  public const INSTANCE_TYPE_SECONDARY = 'SECONDARY';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_READY = 'READY';
  
  public const STATE_STOPPED = 'STOPPED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_MAINTENANCE = 'MAINTENANCE';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_BOOTSTRAPPING = 'BOOTSTRAPPING';
  
  public const STATE_PROMOTING = 'PROMOTING';
  protected $collection_key = 'outboundPublicIpAddresses';
  
  public $activationPolicy;
  
  public $annotations;
  
  public $availabilityType;
  protected $clientConnectionConfigType = ClientConnectionConfig::class;
  protected $clientConnectionConfigDataType = '';
  protected $connectionPoolConfigType = ConnectionPoolConfig::class;
  protected $connectionPoolConfigDataType = '';
  
  public $createTime;
  
  public $databaseFlags;
  
  public $deleteTime;
  
  public $displayName;
  
  public $etag;
  
  public $gceZone;
  
  public $instanceType;
  
  public $ipAddress;
  
  public $labels;
  protected $machineConfigType = MachineConfig::class;
  protected $machineConfigDataType = '';
  
  public $maintenanceVersionName;
  
  public $name;
  protected $networkConfigType = InstanceNetworkConfig::class;
  protected $networkConfigDataType = '';
  protected $nodesType = Node::class;
  protected $nodesDataType = 'array';
  protected $observabilityConfigType = ObservabilityInstanceConfig::class;
  protected $observabilityConfigDataType = '';
  
  public $outboundPublicIpAddresses;
  protected $pscInstanceConfigType = PscInstanceConfig::class;
  protected $pscInstanceConfigDataType = '';
  
  public $publicIpAddress;
  protected $queryInsightsConfigType = QueryInsightsInstanceConfig::class;
  protected $queryInsightsConfigDataType = '';
  protected $readPoolConfigType = ReadPoolConfig::class;
  protected $readPoolConfigDataType = '';
  
  public $reconciling;
  
  public $satisfiesPzs;
  
  public $state;
  
  public $uid;
  
  public $updateTime;
  protected $writableNodeType = Node::class;
  protected $writableNodeDataType = '';

  
  public function setActivationPolicy($activationPolicy)
  {
    $this->activationPolicy = $activationPolicy;
  }
  
  public function getActivationPolicy()
  {
    return $this->activationPolicy;
  }
  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setAvailabilityType($availabilityType)
  {
    $this->availabilityType = $availabilityType;
  }
  
  public function getAvailabilityType()
  {
    return $this->availabilityType;
  }
  
  public function setClientConnectionConfig(ClientConnectionConfig $clientConnectionConfig)
  {
    $this->clientConnectionConfig = $clientConnectionConfig;
  }
  
  public function getClientConnectionConfig()
  {
    return $this->clientConnectionConfig;
  }
  
  public function setConnectionPoolConfig(ConnectionPoolConfig $connectionPoolConfig)
  {
    $this->connectionPoolConfig = $connectionPoolConfig;
  }
  
  public function getConnectionPoolConfig()
  {
    return $this->connectionPoolConfig;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDatabaseFlags($databaseFlags)
  {
    $this->databaseFlags = $databaseFlags;
  }
  
  public function getDatabaseFlags()
  {
    return $this->databaseFlags;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setGceZone($gceZone)
  {
    $this->gceZone = $gceZone;
  }
  
  public function getGceZone()
  {
    return $this->gceZone;
  }
  
  public function setInstanceType($instanceType)
  {
    $this->instanceType = $instanceType;
  }
  
  public function getInstanceType()
  {
    return $this->instanceType;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMachineConfig(MachineConfig $machineConfig)
  {
    $this->machineConfig = $machineConfig;
  }
  
  public function getMachineConfig()
  {
    return $this->machineConfig;
  }
  
  public function setMaintenanceVersionName($maintenanceVersionName)
  {
    $this->maintenanceVersionName = $maintenanceVersionName;
  }
  
  public function getMaintenanceVersionName()
  {
    return $this->maintenanceVersionName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkConfig(InstanceNetworkConfig $networkConfig)
  {
    $this->networkConfig = $networkConfig;
  }
  
  public function getNetworkConfig()
  {
    return $this->networkConfig;
  }
  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
  
  public function setObservabilityConfig(ObservabilityInstanceConfig $observabilityConfig)
  {
    $this->observabilityConfig = $observabilityConfig;
  }
  
  public function getObservabilityConfig()
  {
    return $this->observabilityConfig;
  }
  
  public function setOutboundPublicIpAddresses($outboundPublicIpAddresses)
  {
    $this->outboundPublicIpAddresses = $outboundPublicIpAddresses;
  }
  
  public function getOutboundPublicIpAddresses()
  {
    return $this->outboundPublicIpAddresses;
  }
  
  public function setPscInstanceConfig(PscInstanceConfig $pscInstanceConfig)
  {
    $this->pscInstanceConfig = $pscInstanceConfig;
  }
  
  public function getPscInstanceConfig()
  {
    return $this->pscInstanceConfig;
  }
  
  public function setPublicIpAddress($publicIpAddress)
  {
    $this->publicIpAddress = $publicIpAddress;
  }
  
  public function getPublicIpAddress()
  {
    return $this->publicIpAddress;
  }
  
  public function setQueryInsightsConfig(QueryInsightsInstanceConfig $queryInsightsConfig)
  {
    $this->queryInsightsConfig = $queryInsightsConfig;
  }
  
  public function getQueryInsightsConfig()
  {
    return $this->queryInsightsConfig;
  }
  
  public function setReadPoolConfig(ReadPoolConfig $readPoolConfig)
  {
    $this->readPoolConfig = $readPoolConfig;
  }
  
  public function getReadPoolConfig()
  {
    return $this->readPoolConfig;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setWritableNode(Node $writableNode)
  {
    $this->writableNode = $writableNode;
  }
  
  public function getWritableNode()
  {
    return $this->writableNode;
  }
}


class_alias(Instance::class, 'Google_Service_CloudAlloyDBAdmin_Instance');
