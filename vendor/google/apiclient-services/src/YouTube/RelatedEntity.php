<?php


namespace Google\Service\YouTube;

class RelatedEntity extends \Google\Model
{
  protected $entityType = Entity::class;
  protected $entityDataType = '';

  
  public function setEntity(Entity $entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
  }
}


class_alias(RelatedEntity::class, 'Google_Service_YouTube_RelatedEntity');
