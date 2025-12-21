<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DiscoveryEventEntityDetails extends \Google\Model
{
  
  public const TYPE_ENTITY_TYPE_UNSPECIFIED = 'ENTITY_TYPE_UNSPECIFIED';
  
  public const TYPE_TABLE = 'TABLE';
  
  public const TYPE_FILESET = 'FILESET';
  
  public $entity;
  
  public $type;

  
  public function setEntity($entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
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


class_alias(GoogleCloudDataplexV1DiscoveryEventEntityDetails::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DiscoveryEventEntityDetails');
