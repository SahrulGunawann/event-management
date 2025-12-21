<?php


namespace Google\Service\Datastore;

class GoogleDatastoreAdminV1MigrationStateEvent extends \Google\Model
{
  
  public const STATE_MIGRATION_STATE_UNSPECIFIED = 'MIGRATION_STATE_UNSPECIFIED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_PAUSED = 'PAUSED';
  
  public const STATE_COMPLETE = 'COMPLETE';
  
  public $state;

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleDatastoreAdminV1MigrationStateEvent::class, 'Google_Service_Datastore_GoogleDatastoreAdminV1MigrationStateEvent');
