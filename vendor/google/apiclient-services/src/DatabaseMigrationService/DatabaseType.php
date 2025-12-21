<?php


namespace Google\Service\DatabaseMigrationService;

class DatabaseType extends \Google\Model
{
  
  public const ENGINE_DATABASE_ENGINE_UNSPECIFIED = 'DATABASE_ENGINE_UNSPECIFIED';
  
  public const ENGINE_MYSQL = 'MYSQL';
  
  public const ENGINE_POSTGRESQL = 'POSTGRESQL';
  
  public const ENGINE_SQLSERVER = 'SQLSERVER';
  
  public const ENGINE_ORACLE = 'ORACLE';
  
  public const PROVIDER_DATABASE_PROVIDER_UNSPECIFIED = 'DATABASE_PROVIDER_UNSPECIFIED';
  
  public const PROVIDER_CLOUDSQL = 'CLOUDSQL';
  
  public const PROVIDER_RDS = 'RDS';
  
  public const PROVIDER_AURORA = 'AURORA';
  
  public const PROVIDER_ALLOYDB = 'ALLOYDB';
  
  public const PROVIDER_AZURE_DATABASE = 'AZURE_DATABASE';
  
  public $engine;
  
  public $provider;

  
  public function setEngine($engine)
  {
    $this->engine = $engine;
  }
  
  public function getEngine()
  {
    return $this->engine;
  }
  
  public function setProvider($provider)
  {
    $this->provider = $provider;
  }
  
  public function getProvider()
  {
    return $this->provider;
  }
}


class_alias(DatabaseType::class, 'Google_Service_DatabaseMigrationService_DatabaseType');
