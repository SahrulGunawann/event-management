<?php


namespace Google\Service\AlertCenter;

class EntityList extends \Google\Collection
{
  protected $collection_key = 'headers';
  protected $entitiesType = Entity::class;
  protected $entitiesDataType = 'array';
  
  public $headers;
  
  public $name;

  
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  
  public function getEntities()
  {
    return $this->entities;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(EntityList::class, 'Google_Service_AlertCenter_EntityList');
