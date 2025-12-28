<?php


namespace Google\Service\DatabaseMigrationService;

class MappingRuleFilter extends \Google\Collection
{
  protected $collection_key = 'entities';
  
  public $entities;
  
  public $entityNameContains;
  
  public $entityNamePrefix;
  
  public $entityNameSuffix;
  
  public $parentEntity;

  
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  
  public function getEntities()
  {
    return $this->entities;
  }
  
  public function setEntityNameContains($entityNameContains)
  {
    $this->entityNameContains = $entityNameContains;
  }
  
  public function getEntityNameContains()
  {
    return $this->entityNameContains;
  }
  
  public function setEntityNamePrefix($entityNamePrefix)
  {
    $this->entityNamePrefix = $entityNamePrefix;
  }
  
  public function getEntityNamePrefix()
  {
    return $this->entityNamePrefix;
  }
  
  public function setEntityNameSuffix($entityNameSuffix)
  {
    $this->entityNameSuffix = $entityNameSuffix;
  }
  
  public function getEntityNameSuffix()
  {
    return $this->entityNameSuffix;
  }
  
  public function setParentEntity($parentEntity)
  {
    $this->parentEntity = $parentEntity;
  }
  
  public function getParentEntity()
  {
    return $this->parentEntity;
  }
}


class_alias(MappingRuleFilter::class, 'Google_Service_DatabaseMigrationService_MappingRuleFilter');
