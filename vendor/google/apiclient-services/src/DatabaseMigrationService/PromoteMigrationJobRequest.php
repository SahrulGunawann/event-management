<?php


namespace Google\Service\DatabaseMigrationService;

class PromoteMigrationJobRequest extends \Google\Model
{
  protected $objectsFilterType = MigrationJobObjectsConfig::class;
  protected $objectsFilterDataType = '';

  
  public function setObjectsFilter(MigrationJobObjectsConfig $objectsFilter)
  {
    $this->objectsFilter = $objectsFilter;
  }
  
  public function getObjectsFilter()
  {
    return $this->objectsFilter;
  }
}


class_alias(PromoteMigrationJobRequest::class, 'Google_Service_DatabaseMigrationService_PromoteMigrationJobRequest');
