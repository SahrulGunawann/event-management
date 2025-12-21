<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaConnectionSchemaMetadata extends \Google\Collection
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


class_alias(GoogleCloudIntegrationsV1alphaConnectionSchemaMetadata::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaConnectionSchemaMetadata');
