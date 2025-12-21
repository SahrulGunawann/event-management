<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV1alphaCompleteMigrationResponse extends \Google\Model
{
  
  public $migrationExecution;

  
  public function setMigrationExecution($migrationExecution)
  {
    $this->migrationExecution = $migrationExecution;
  }
  
  public function getMigrationExecution()
  {
    return $this->migrationExecution;
  }
}


class_alias(GoogleCloudMetastoreV1alphaCompleteMigrationResponse::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV1alphaCompleteMigrationResponse');
