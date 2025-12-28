<?php


namespace Google\Service\MigrationCenterAPI;

class DatabaseDeploymentDetailsAggregatedStats extends \Google\Model
{
  
  public $databaseCount;

  
  public function setDatabaseCount($databaseCount)
  {
    $this->databaseCount = $databaseCount;
  }
  
  public function getDatabaseCount()
  {
    return $this->databaseCount;
  }
}


class_alias(DatabaseDeploymentDetailsAggregatedStats::class, 'Google_Service_MigrationCenterAPI_DatabaseDeploymentDetailsAggregatedStats');
