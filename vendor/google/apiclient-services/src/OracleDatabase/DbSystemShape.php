<?php


namespace Google\Service\OracleDatabase;

class DbSystemShape extends \Google\Model
{
  
  public $availableCoreCountPerNode;
  
  public $availableDataStorageTb;
  
  public $availableMemoryPerNodeGb;
  
  public $maxNodeCount;
  
  public $maxStorageCount;
  
  public $minCoreCountPerNode;
  
  public $minDbNodeStoragePerNodeGb;
  
  public $minMemoryPerNodeGb;
  
  public $minNodeCount;
  
  public $minStorageCount;
  
  public $name;
  
  public $shape;

  
  public function setAvailableCoreCountPerNode($availableCoreCountPerNode)
  {
    $this->availableCoreCountPerNode = $availableCoreCountPerNode;
  }
  
  public function getAvailableCoreCountPerNode()
  {
    return $this->availableCoreCountPerNode;
  }
  
  public function setAvailableDataStorageTb($availableDataStorageTb)
  {
    $this->availableDataStorageTb = $availableDataStorageTb;
  }
  
  public function getAvailableDataStorageTb()
  {
    return $this->availableDataStorageTb;
  }
  
  public function setAvailableMemoryPerNodeGb($availableMemoryPerNodeGb)
  {
    $this->availableMemoryPerNodeGb = $availableMemoryPerNodeGb;
  }
  
  public function getAvailableMemoryPerNodeGb()
  {
    return $this->availableMemoryPerNodeGb;
  }
  
  public function setMaxNodeCount($maxNodeCount)
  {
    $this->maxNodeCount = $maxNodeCount;
  }
  
  public function getMaxNodeCount()
  {
    return $this->maxNodeCount;
  }
  
  public function setMaxStorageCount($maxStorageCount)
  {
    $this->maxStorageCount = $maxStorageCount;
  }
  
  public function getMaxStorageCount()
  {
    return $this->maxStorageCount;
  }
  
  public function setMinCoreCountPerNode($minCoreCountPerNode)
  {
    $this->minCoreCountPerNode = $minCoreCountPerNode;
  }
  
  public function getMinCoreCountPerNode()
  {
    return $this->minCoreCountPerNode;
  }
  
  public function setMinDbNodeStoragePerNodeGb($minDbNodeStoragePerNodeGb)
  {
    $this->minDbNodeStoragePerNodeGb = $minDbNodeStoragePerNodeGb;
  }
  
  public function getMinDbNodeStoragePerNodeGb()
  {
    return $this->minDbNodeStoragePerNodeGb;
  }
  
  public function setMinMemoryPerNodeGb($minMemoryPerNodeGb)
  {
    $this->minMemoryPerNodeGb = $minMemoryPerNodeGb;
  }
  
  public function getMinMemoryPerNodeGb()
  {
    return $this->minMemoryPerNodeGb;
  }
  
  public function setMinNodeCount($minNodeCount)
  {
    $this->minNodeCount = $minNodeCount;
  }
  
  public function getMinNodeCount()
  {
    return $this->minNodeCount;
  }
  
  public function setMinStorageCount($minStorageCount)
  {
    $this->minStorageCount = $minStorageCount;
  }
  
  public function getMinStorageCount()
  {
    return $this->minStorageCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setShape($shape)
  {
    $this->shape = $shape;
  }
  
  public function getShape()
  {
    return $this->shape;
  }
}


class_alias(DbSystemShape::class, 'Google_Service_OracleDatabase_DbSystemShape');
