<?php


namespace Google\Service\VMwareEngine;

class NodeType extends \Google\Collection
{
  
  public const KIND_KIND_UNSPECIFIED = 'KIND_UNSPECIFIED';
  
  public const KIND_STANDARD = 'STANDARD';
  
  public const KIND_STORAGE_ONLY = 'STORAGE_ONLY';
  protected $collection_key = 'families';
  
  public $availableCustomCoreCounts;
  
  public $capabilities;
  
  public $diskSizeGb;
  
  public $displayName;
  
  public $families;
  
  public $kind;
  
  public $memoryGb;
  
  public $name;
  
  public $nodeTypeId;
  
  public $totalCoreCount;
  
  public $virtualCpuCount;

  
  public function setAvailableCustomCoreCounts($availableCustomCoreCounts)
  {
    $this->availableCustomCoreCounts = $availableCustomCoreCounts;
  }
  
  public function getAvailableCustomCoreCounts()
  {
    return $this->availableCustomCoreCounts;
  }
  
  public function setCapabilities($capabilities)
  {
    $this->capabilities = $capabilities;
  }
  
  public function getCapabilities()
  {
    return $this->capabilities;
  }
  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFamilies($families)
  {
    $this->families = $families;
  }
  
  public function getFamilies()
  {
    return $this->families;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMemoryGb($memoryGb)
  {
    $this->memoryGb = $memoryGb;
  }
  
  public function getMemoryGb()
  {
    return $this->memoryGb;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeTypeId($nodeTypeId)
  {
    $this->nodeTypeId = $nodeTypeId;
  }
  
  public function getNodeTypeId()
  {
    return $this->nodeTypeId;
  }
  
  public function setTotalCoreCount($totalCoreCount)
  {
    $this->totalCoreCount = $totalCoreCount;
  }
  
  public function getTotalCoreCount()
  {
    return $this->totalCoreCount;
  }
  
  public function setVirtualCpuCount($virtualCpuCount)
  {
    $this->virtualCpuCount = $virtualCpuCount;
  }
  
  public function getVirtualCpuCount()
  {
    return $this->virtualCpuCount;
  }
}


class_alias(NodeType::class, 'Google_Service_VMwareEngine_NodeType');
