<?php


namespace Google\Service\DatabaseMigrationService;

class MigrationJobObjectsConfig extends \Google\Model
{
  protected $sourceObjectsConfigType = SourceObjectsConfig::class;
  protected $sourceObjectsConfigDataType = '';

  
  public function setSourceObjectsConfig(SourceObjectsConfig $sourceObjectsConfig)
  {
    $this->sourceObjectsConfig = $sourceObjectsConfig;
  }
  
  public function getSourceObjectsConfig()
  {
    return $this->sourceObjectsConfig;
  }
}


class_alias(MigrationJobObjectsConfig::class, 'Google_Service_DatabaseMigrationService_MigrationJobObjectsConfig');
