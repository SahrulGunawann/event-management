<?php


namespace Google\Service\MigrationCenterAPI;

class DatabaseDetailsParentDatabaseDeployment extends \Google\Model
{
  
  public $generatedId;
  
  public $manualUniqueId;

  
  public function setGeneratedId($generatedId)
  {
    $this->generatedId = $generatedId;
  }
  
  public function getGeneratedId()
  {
    return $this->generatedId;
  }
  
  public function setManualUniqueId($manualUniqueId)
  {
    $this->manualUniqueId = $manualUniqueId;
  }
  
  public function getManualUniqueId()
  {
    return $this->manualUniqueId;
  }
}


class_alias(DatabaseDetailsParentDatabaseDeployment::class, 'Google_Service_MigrationCenterAPI_DatabaseDetailsParentDatabaseDeployment');
