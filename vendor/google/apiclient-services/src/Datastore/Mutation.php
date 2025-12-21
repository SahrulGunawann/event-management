<?php


namespace Google\Service\Datastore;

class Mutation extends \Google\Collection
{
  
  public const CONFLICT_RESOLUTION_STRATEGY_STRATEGY_UNSPECIFIED = 'STRATEGY_UNSPECIFIED';
  
  public const CONFLICT_RESOLUTION_STRATEGY_SERVER_VALUE = 'SERVER_VALUE';
  
  public const CONFLICT_RESOLUTION_STRATEGY_FAIL = 'FAIL';
  protected $collection_key = 'propertyTransforms';
  
  public $baseVersion;
  
  public $conflictResolutionStrategy;
  protected $deleteType = Key::class;
  protected $deleteDataType = '';
  protected $insertType = Entity::class;
  protected $insertDataType = '';
  protected $propertyMaskType = PropertyMask::class;
  protected $propertyMaskDataType = '';
  protected $propertyTransformsType = PropertyTransform::class;
  protected $propertyTransformsDataType = 'array';
  protected $updateType = Entity::class;
  protected $updateDataType = '';
  
  public $updateTime;
  protected $upsertType = Entity::class;
  protected $upsertDataType = '';

  
  public function setBaseVersion($baseVersion)
  {
    $this->baseVersion = $baseVersion;
  }
  
  public function getBaseVersion()
  {
    return $this->baseVersion;
  }
  
  public function setConflictResolutionStrategy($conflictResolutionStrategy)
  {
    $this->conflictResolutionStrategy = $conflictResolutionStrategy;
  }
  
  public function getConflictResolutionStrategy()
  {
    return $this->conflictResolutionStrategy;
  }
  
  public function setDelete(Key $delete)
  {
    $this->delete = $delete;
  }
  
  public function getDelete()
  {
    return $this->delete;
  }
  
  public function setInsert(Entity $insert)
  {
    $this->insert = $insert;
  }
  
  public function getInsert()
  {
    return $this->insert;
  }
  
  public function setPropertyMask(PropertyMask $propertyMask)
  {
    $this->propertyMask = $propertyMask;
  }
  
  public function getPropertyMask()
  {
    return $this->propertyMask;
  }
  
  public function setPropertyTransforms($propertyTransforms)
  {
    $this->propertyTransforms = $propertyTransforms;
  }
  
  public function getPropertyTransforms()
  {
    return $this->propertyTransforms;
  }
  
  public function setUpdate(Entity $update)
  {
    $this->update = $update;
  }
  
  public function getUpdate()
  {
    return $this->update;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUpsert(Entity $upsert)
  {
    $this->upsert = $upsert;
  }
  
  public function getUpsert()
  {
    return $this->upsert;
  }
}


class_alias(Mutation::class, 'Google_Service_Datastore_Mutation');
