<?php


namespace Google\Service\DatabaseMigrationService;

class EntityMove extends \Google\Model
{
  
  public $newSchema;

  
  public function setNewSchema($newSchema)
  {
    $this->newSchema = $newSchema;
  }
  
  public function getNewSchema()
  {
    return $this->newSchema;
  }
}


class_alias(EntityMove::class, 'Google_Service_DatabaseMigrationService_EntityMove');
