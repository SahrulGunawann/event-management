<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DiscoveryEventPartitionDetails extends \Google\Collection
{
  
  public const TYPE_ENTITY_TYPE_UNSPECIFIED = 'ENTITY_TYPE_UNSPECIFIED';
  
  public const TYPE_TABLE = 'TABLE';
  
  public const TYPE_FILESET = 'FILESET';
  protected $collection_key = 'sampledDataLocations';
  
  public $entity;
  
  public $partition;
  
  public $sampledDataLocations;
  
  public $type;

  
  public function setEntity($entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
  }
  
  public function setPartition($partition)
  {
    $this->partition = $partition;
  }
  
  public function getPartition()
  {
    return $this->partition;
  }
  
  public function setSampledDataLocations($sampledDataLocations)
  {
    $this->sampledDataLocations = $sampledDataLocations;
  }
  
  public function getSampledDataLocations()
  {
    return $this->sampledDataLocations;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDataplexV1DiscoveryEventPartitionDetails::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DiscoveryEventPartitionDetails');
