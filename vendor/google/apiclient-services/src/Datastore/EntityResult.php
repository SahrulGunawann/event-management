<?php


namespace Google\Service\Datastore;

class EntityResult extends \Google\Model
{
  
  public $createTime;
  
  public $cursor;
  protected $entityType = Entity::class;
  protected $entityDataType = '';
  
  public $updateTime;
  
  public $version;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCursor($cursor)
  {
    $this->cursor = $cursor;
  }
  
  public function getCursor()
  {
    return $this->cursor;
  }
  
  public function setEntity(Entity $entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(EntityResult::class, 'Google_Service_Datastore_EntityResult');
