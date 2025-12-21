<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1GovernanceEventEntity extends \Google\Model
{
  
  public const ENTITY_TYPE_ENTITY_TYPE_UNSPECIFIED = 'ENTITY_TYPE_UNSPECIFIED';
  
  public const ENTITY_TYPE_TABLE = 'TABLE';
  
  public const ENTITY_TYPE_FILESET = 'FILESET';
  
  public $entity;
  
  public $entityType;

  
  public function setEntity($entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
  }
  
  public function setEntityType($entityType)
  {
    $this->entityType = $entityType;
  }
  
  public function getEntityType()
  {
    return $this->entityType;
  }
}


class_alias(GoogleCloudDataplexV1GovernanceEventEntity::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1GovernanceEventEntity');
