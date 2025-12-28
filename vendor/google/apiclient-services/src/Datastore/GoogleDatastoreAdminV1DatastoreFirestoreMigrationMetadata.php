<?php


namespace Google\Service\Datastore;

class GoogleDatastoreAdminV1DatastoreFirestoreMigrationMetadata extends \Google\Model
{
  
  public const MIGRATION_STATE_MIGRATION_STATE_UNSPECIFIED = 'MIGRATION_STATE_UNSPECIFIED';
  
  public const MIGRATION_STATE_RUNNING = 'RUNNING';
  
  public const MIGRATION_STATE_PAUSED = 'PAUSED';
  
  public const MIGRATION_STATE_COMPLETE = 'COMPLETE';
  
  public const MIGRATION_STEP_MIGRATION_STEP_UNSPECIFIED = 'MIGRATION_STEP_UNSPECIFIED';
  
  public const MIGRATION_STEP_PREPARE = 'PREPARE';
  
  public const MIGRATION_STEP_START = 'START';
  
  public const MIGRATION_STEP_APPLY_WRITES_SYNCHRONOUSLY = 'APPLY_WRITES_SYNCHRONOUSLY';
  
  public const MIGRATION_STEP_COPY_AND_VERIFY = 'COPY_AND_VERIFY';
  
  public const MIGRATION_STEP_REDIRECT_EVENTUALLY_CONSISTENT_READS = 'REDIRECT_EVENTUALLY_CONSISTENT_READS';
  
  public const MIGRATION_STEP_REDIRECT_STRONGLY_CONSISTENT_READS = 'REDIRECT_STRONGLY_CONSISTENT_READS';
  
  public const MIGRATION_STEP_REDIRECT_WRITES = 'REDIRECT_WRITES';
  
  public $migrationState;
  
  public $migrationStep;

  
  public function setMigrationState($migrationState)
  {
    $this->migrationState = $migrationState;
  }
  
  public function getMigrationState()
  {
    return $this->migrationState;
  }
  
  public function setMigrationStep($migrationStep)
  {
    $this->migrationStep = $migrationStep;
  }
  
  public function getMigrationStep()
  {
    return $this->migrationStep;
  }
}


class_alias(GoogleDatastoreAdminV1DatastoreFirestoreMigrationMetadata::class, 'Google_Service_Datastore_GoogleDatastoreAdminV1DatastoreFirestoreMigrationMetadata');
