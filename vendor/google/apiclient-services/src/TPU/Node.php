<?php


namespace Google\Service\TPU;

class Node extends \Google\Collection
{
  
  public const API_VERSION_API_VERSION_UNSPECIFIED = 'API_VERSION_UNSPECIFIED';
  
  public const API_VERSION_V1_ALPHA1 = 'V1_ALPHA1';
  
  public const API_VERSION_V1 = 'V1';
  
  public const API_VERSION_V2_ALPHA1 = 'V2_ALPHA1';
  
  public const API_VERSION_V2 = 'V2';
  
  public const HEALTH_HEALTH_UNSPECIFIED = 'HEALTH_UNSPECIFIED';
  
  public const HEALTH_HEALTHY = 'HEALTHY';
  
  public const HEALTH_TIMEOUT = 'TIMEOUT';
  
  public const HEALTH_UNHEALTHY_TENSORFLOW = 'UNHEALTHY_TENSORFLOW';
  
  public const HEALTH_UNHEALTHY_MAINTENANCE = 'UNHEALTHY_MAINTENANCE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_RESTARTING = 'RESTARTING';
  
  public const STATE_REIMAGING = 'REIMAGING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_REPAIRING = 'REPAIRING';
  
  public const STATE_STOPPED = 'STOPPED';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_STARTING = 'STARTING';
  
  public const STATE_PREEMPTED = 'PREEMPTED';
  
  public const STATE_TERMINATED = 'TERMINATED';
  
  public const STATE_HIDING = 'HIDING';
  
  public const STATE_HIDDEN = 'HIDDEN';
  
  public const STATE_UNHIDING = 'UNHIDING';
  
  public const STATE_UNKNOWN = 'UNKNOWN';
  protected $collection_key = 'tags';
  protected $acceleratorConfigType = AcceleratorConfig::class;
  protected $acceleratorConfigDataType = '';
  
  public $acceleratorType;
  
  public $apiVersion;
  protected $bootDiskConfigType = BootDiskConfig::class;
  protected $bootDiskConfigDataType = '';
  
  public $cidrBlock;
  
  public $createTime;
  protected $dataDisksType = AttachedDisk::class;
  protected $dataDisksDataType = 'array';
  
  public $description;
  
  public $health;
  
  public $healthDescription;
  
  public $id;
  
  public $labels;
  
  public $metadata;
  
  public $multisliceNode;
  
  public $name;
  protected $networkConfigType = NetworkConfig::class;
  protected $networkConfigDataType = '';
  protected $networkConfigsType = NetworkConfig::class;
  protected $networkConfigsDataType = 'array';
  protected $networkEndpointsType = NetworkEndpoint::class;
  protected $networkEndpointsDataType = 'array';
  
  public $queuedResource;
  
  public $runtimeVersion;
  protected $schedulingConfigType = SchedulingConfig::class;
  protected $schedulingConfigDataType = '';
  protected $serviceAccountType = ServiceAccount::class;
  protected $serviceAccountDataType = '';
  protected $shieldedInstanceConfigType = ShieldedInstanceConfig::class;
  protected $shieldedInstanceConfigDataType = '';
  
  public $state;
  protected $symptomsType = Symptom::class;
  protected $symptomsDataType = 'array';
  
  public $tags;
  protected $upcomingMaintenanceType = UpcomingMaintenance::class;
  protected $upcomingMaintenanceDataType = '';

  
  public function setAcceleratorConfig(AcceleratorConfig $acceleratorConfig)
  {
    $this->acceleratorConfig = $acceleratorConfig;
  }
  
  public function getAcceleratorConfig()
  {
    return $this->acceleratorConfig;
  }
  
  public function setAcceleratorType($acceleratorType)
  {
    $this->acceleratorType = $acceleratorType;
  }
  
  public function getAcceleratorType()
  {
    return $this->acceleratorType;
  }
  
  public function setApiVersion($apiVersion)
  {
    $this->apiVersion = $apiVersion;
  }
  
  public function getApiVersion()
  {
    return $this->apiVersion;
  }
  
  public function setBootDiskConfig(BootDiskConfig $bootDiskConfig)
  {
    $this->bootDiskConfig = $bootDiskConfig;
  }
  
  public function getBootDiskConfig()
  {
    return $this->bootDiskConfig;
  }
  
  public function setCidrBlock($cidrBlock)
  {
    $this->cidrBlock = $cidrBlock;
  }
  
  public function getCidrBlock()
  {
    return $this->cidrBlock;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataDisks($dataDisks)
  {
    $this->dataDisks = $dataDisks;
  }
  
  public function getDataDisks()
  {
    return $this->dataDisks;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setHealth($health)
  {
    $this->health = $health;
  }
  
  public function getHealth()
  {
    return $this->health;
  }
  
  public function setHealthDescription($healthDescription)
  {
    $this->healthDescription = $healthDescription;
  }
  
  public function getHealthDescription()
  {
    return $this->healthDescription;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMultisliceNode($multisliceNode)
  {
    $this->multisliceNode = $multisliceNode;
  }
  
  public function getMultisliceNode()
  {
    return $this->multisliceNode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkConfig(NetworkConfig $networkConfig)
  {
    $this->networkConfig = $networkConfig;
  }
  
  public function getNetworkConfig()
  {
    return $this->networkConfig;
  }
  
  public function setNetworkConfigs($networkConfigs)
  {
    $this->networkConfigs = $networkConfigs;
  }
  
  public function getNetworkConfigs()
  {
    return $this->networkConfigs;
  }
  
  public function setNetworkEndpoints($networkEndpoints)
  {
    $this->networkEndpoints = $networkEndpoints;
  }
  
  public function getNetworkEndpoints()
  {
    return $this->networkEndpoints;
  }
  
  public function setQueuedResource($queuedResource)
  {
    $this->queuedResource = $queuedResource;
  }
  
  public function getQueuedResource()
  {
    return $this->queuedResource;
  }
  
  public function setRuntimeVersion($runtimeVersion)
  {
    $this->runtimeVersion = $runtimeVersion;
  }
  
  public function getRuntimeVersion()
  {
    return $this->runtimeVersion;
  }
  
  public function setSchedulingConfig(SchedulingConfig $schedulingConfig)
  {
    $this->schedulingConfig = $schedulingConfig;
  }
  
  public function getSchedulingConfig()
  {
    return $this->schedulingConfig;
  }
  
  public function setServiceAccount(ServiceAccount $serviceAccount)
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
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSymptoms($symptoms)
  {
    $this->symptoms = $symptoms;
  }
  
  public function getSymptoms()
  {
    return $this->symptoms;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setUpcomingMaintenance(UpcomingMaintenance $upcomingMaintenance)
  {
    $this->upcomingMaintenance = $upcomingMaintenance;
  }
  
  public function getUpcomingMaintenance()
  {
    return $this->upcomingMaintenance;
  }
}


class_alias(Node::class, 'Google_Service_TPU_Node');
