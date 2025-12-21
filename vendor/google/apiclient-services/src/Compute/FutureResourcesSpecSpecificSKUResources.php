<?php


namespace Google\Service\Compute;

class FutureResourcesSpecSpecificSKUResources extends \Google\Collection
{
  protected $collection_key = 'localSsdPartitions';
  
  public $instanceCount;
  protected $localSsdPartitionsType = FutureResourcesSpecLocalSsdPartition::class;
  protected $localSsdPartitionsDataType = 'array';
  
  public $machineType;

  
  public function setInstanceCount($instanceCount)
  {
    $this->instanceCount = $instanceCount;
  }
  
  public function getInstanceCount()
  {
    return $this->instanceCount;
  }
  
  public function setLocalSsdPartitions($localSsdPartitions)
  {
    $this->localSsdPartitions = $localSsdPartitions;
  }
  
  public function getLocalSsdPartitions()
  {
    return $this->localSsdPartitions;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
}


class_alias(FutureResourcesSpecSpecificSKUResources::class, 'Google_Service_Compute_FutureResourcesSpecSpecificSKUResources');
