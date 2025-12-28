<?php


namespace Google\Service\DatabaseMigrationService;

class DatabaseEngineInfo extends \Google\Model
{
  
  public const ENGINE_DATABASE_ENGINE_UNSPECIFIED = 'DATABASE_ENGINE_UNSPECIFIED';
  
  public const ENGINE_MYSQL = 'MYSQL';
  
  public const ENGINE_POSTGRESQL = 'POSTGRESQL';
  
  public const ENGINE_SQLSERVER = 'SQLSERVER';
  
  public const ENGINE_ORACLE = 'ORACLE';
  
  public $engine;
  
  public $version;

  
  public function setEngine($engine)
  {
    $this->engine = $engine;
  }
  
  public function getEngine()
  {
    return $this->engine;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(DatabaseEngineInfo::class, 'Google_Service_DatabaseMigrationService_DatabaseEngineInfo');
