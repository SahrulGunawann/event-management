<?php


namespace Google\Service\Connectors;

class ConnectionSchemaMetadata extends \Google\Collection
{
  protected $collection_key = 'entities';
  
  public $actions;
  
  public $entities;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  
  public function getEntities()
  {
    return $this->entities;
  }
}


class_alias(ConnectionSchemaMetadata::class, 'Google_Service_Connectors_ConnectionSchemaMetadata');
