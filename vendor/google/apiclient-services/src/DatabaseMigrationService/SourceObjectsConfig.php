<?php


namespace Google\Service\DatabaseMigrationService;

class SourceObjectsConfig extends \Google\Collection
{
  
  public const OBJECTS_SELECTION_TYPE_OBJECTS_SELECTION_TYPE_UNSPECIFIED = 'OBJECTS_SELECTION_TYPE_UNSPECIFIED';
  
  public const OBJECTS_SELECTION_TYPE_ALL_OBJECTS = 'ALL_OBJECTS';
  
  public const OBJECTS_SELECTION_TYPE_SPECIFIED_OBJECTS = 'SPECIFIED_OBJECTS';
  protected $collection_key = 'objectConfigs';
  protected $objectConfigsType = SourceObjectConfig::class;
  protected $objectConfigsDataType = 'array';
  
  public $objectsSelectionType;

  
  public function setObjectConfigs($objectConfigs)
  {
    $this->objectConfigs = $objectConfigs;
  }
  
  public function getObjectConfigs()
  {
    return $this->objectConfigs;
  }
  
  public function setObjectsSelectionType($objectsSelectionType)
  {
    $this->objectsSelectionType = $objectsSelectionType;
  }
  
  public function getObjectsSelectionType()
  {
    return $this->objectsSelectionType;
  }
}


class_alias(SourceObjectsConfig::class, 'Google_Service_DatabaseMigrationService_SourceObjectsConfig');
