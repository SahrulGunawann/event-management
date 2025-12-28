<?php


namespace Google\Service\Compute;

class NodeTemplate extends \Google\Collection
{
  public const CPU_OVERCOMMIT_TYPE_CPU_OVERCOMMIT_TYPE_UNSPECIFIED = 'CPU_OVERCOMMIT_TYPE_UNSPECIFIED';
  public const CPU_OVERCOMMIT_TYPE_ENABLED = 'ENABLED';
  public const CPU_OVERCOMMIT_TYPE_NONE = 'NONE';
  
  public const STATUS_CREATING = 'CREATING';
  
  public const STATUS_DELETING = 'DELETING';
  
  public const STATUS_INVALID = 'INVALID';
  
  public const STATUS_READY = 'READY';
  protected $collection_key = 'disks';
  protected $acceleratorsType = AcceleratorConfig::class;
  protected $acceleratorsDataType = 'array';
  
  public $cpuOvercommitType;
  
  public $creationTimestamp;
  
  public $description;
  protected $disksType = LocalDisk::class;
  protected $disksDataType = 'array';
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $nodeAffinityLabels;
  
  public $nodeType;
  protected $nodeTypeFlexibilityType = NodeTemplateNodeTypeFlexibility::class;
  protected $nodeTypeFlexibilityDataType = '';
  
  public $region;
  
  public $selfLink;
  protected $serverBindingType = ServerBinding::class;
  protected $serverBindingDataType = '';
  
  public $status;
  
  public $statusMessage;

  
  public function setAccelerators($accelerators)
  {
    $this->accelerators = $accelerators;
  }
  
  public function getAccelerators()
  {
    return $this->accelerators;
  }
  
  public function setCpuOvercommitType($cpuOvercommitType)
  {
    $this->cpuOvercommitType = $cpuOvercommitType;
  }
  
  public function getCpuOvercommitType()
  {
    return $this->cpuOvercommitType;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisks($disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeAffinityLabels($nodeAffinityLabels)
  {
    $this->nodeAffinityLabels = $nodeAffinityLabels;
  }
  
  public function getNodeAffinityLabels()
  {
    return $this->nodeAffinityLabels;
  }
  
  public function setNodeType($nodeType)
  {
    $this->nodeType = $nodeType;
  }
  
  public function getNodeType()
  {
    return $this->nodeType;
  }
  
  public function setNodeTypeFlexibility(NodeTemplateNodeTypeFlexibility $nodeTypeFlexibility)
  {
    $this->nodeTypeFlexibility = $nodeTypeFlexibility;
  }
  
  public function getNodeTypeFlexibility()
  {
    return $this->nodeTypeFlexibility;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setServerBinding(ServerBinding $serverBinding)
  {
    $this->serverBinding = $serverBinding;
  }
  
  public function getServerBinding()
  {
    return $this->serverBinding;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
}


class_alias(NodeTemplate::class, 'Google_Service_Compute_NodeTemplate');
