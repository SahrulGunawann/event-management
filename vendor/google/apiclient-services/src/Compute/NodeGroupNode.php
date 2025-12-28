<?php


namespace Google\Service\Compute;

class NodeGroupNode extends \Google\Collection
{
  public const CPU_OVERCOMMIT_TYPE_CPU_OVERCOMMIT_TYPE_UNSPECIFIED = 'CPU_OVERCOMMIT_TYPE_UNSPECIFIED';
  public const CPU_OVERCOMMIT_TYPE_ENABLED = 'ENABLED';
  public const CPU_OVERCOMMIT_TYPE_NONE = 'NONE';
  public const STATUS_CREATING = 'CREATING';
  public const STATUS_DELETING = 'DELETING';
  public const STATUS_INVALID = 'INVALID';
  public const STATUS_READY = 'READY';
  public const STATUS_REPAIRING = 'REPAIRING';
  protected $collection_key = 'instances';
  protected $acceleratorsType = AcceleratorConfig::class;
  protected $acceleratorsDataType = 'array';
  protected $consumedResourcesType = InstanceConsumptionInfo::class;
  protected $consumedResourcesDataType = '';
  
  public $cpuOvercommitType;
  protected $disksType = LocalDisk::class;
  protected $disksDataType = 'array';
  protected $instanceConsumptionDataType = InstanceConsumptionData::class;
  protected $instanceConsumptionDataDataType = 'array';
  
  public $instances;
  
  public $name;
  
  public $nodeType;
  
  public $satisfiesPzs;
  protected $serverBindingType = ServerBinding::class;
  protected $serverBindingDataType = '';
  
  public $serverId;
  
  public $status;
  protected $totalResourcesType = InstanceConsumptionInfo::class;
  protected $totalResourcesDataType = '';
  protected $upcomingMaintenanceType = UpcomingMaintenance::class;
  protected $upcomingMaintenanceDataType = '';

  
  public function setAccelerators($accelerators)
  {
    $this->accelerators = $accelerators;
  }
  
  public function getAccelerators()
  {
    return $this->accelerators;
  }
  
  public function setConsumedResources(InstanceConsumptionInfo $consumedResources)
  {
    $this->consumedResources = $consumedResources;
  }
  
  public function getConsumedResources()
  {
    return $this->consumedResources;
  }
  
  public function setCpuOvercommitType($cpuOvercommitType)
  {
    $this->cpuOvercommitType = $cpuOvercommitType;
  }
  
  public function getCpuOvercommitType()
  {
    return $this->cpuOvercommitType;
  }
  
  public function setDisks($disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
  }
  
  public function setInstanceConsumptionData($instanceConsumptionData)
  {
    $this->instanceConsumptionData = $instanceConsumptionData;
  }
  
  public function getInstanceConsumptionData()
  {
    return $this->instanceConsumptionData;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeType($nodeType)
  {
    $this->nodeType = $nodeType;
  }
  
  public function getNodeType()
  {
    return $this->nodeType;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setServerBinding(ServerBinding $serverBinding)
  {
    $this->serverBinding = $serverBinding;
  }
  
  public function getServerBinding()
  {
    return $this->serverBinding;
  }
  
  public function setServerId($serverId)
  {
    $this->serverId = $serverId;
  }
  
  public function getServerId()
  {
    return $this->serverId;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTotalResources(InstanceConsumptionInfo $totalResources)
  {
    $this->totalResources = $totalResources;
  }
  
  public function getTotalResources()
  {
    return $this->totalResources;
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


class_alias(NodeGroupNode::class, 'Google_Service_Compute_NodeGroupNode');
