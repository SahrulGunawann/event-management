<?php


namespace Google\Service\DatabaseMigrationService;

class RestartMigrationJobRequest extends \Google\Model
{
  protected $objectsFilterType = MigrationJobObjectsConfig::class;
  protected $objectsFilterDataType = '';
  
  public $restartFailedObjects;
  
  public $skipValidation;

  
  public function setObjectsFilter(MigrationJobObjectsConfig $objectsFilter)
  {
    $this->objectsFilter = $objectsFilter;
  }
  
  public function getObjectsFilter()
  {
    return $this->objectsFilter;
  }
  
  public function setRestartFailedObjects($restartFailedObjects)
  {
    $this->restartFailedObjects = $restartFailedObjects;
  }
  
  public function getRestartFailedObjects()
  {
    return $this->restartFailedObjects;
  }
  
  public function setSkipValidation($skipValidation)
  {
    $this->skipValidation = $skipValidation;
  }
  
  public function getSkipValidation()
  {
    return $this->skipValidation;
  }
}


class_alias(RestartMigrationJobRequest::class, 'Google_Service_DatabaseMigrationService_RestartMigrationJobRequest');
