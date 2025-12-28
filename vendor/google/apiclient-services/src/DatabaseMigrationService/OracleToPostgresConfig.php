<?php


namespace Google\Service\DatabaseMigrationService;

class OracleToPostgresConfig extends \Google\Model
{
  protected $oracleSourceConfigType = OracleSourceConfig::class;
  protected $oracleSourceConfigDataType = '';
  protected $postgresDestinationConfigType = PostgresDestinationConfig::class;
  protected $postgresDestinationConfigDataType = '';

  
  public function setOracleSourceConfig(OracleSourceConfig $oracleSourceConfig)
  {
    $this->oracleSourceConfig = $oracleSourceConfig;
  }
  
  public function getOracleSourceConfig()
  {
    return $this->oracleSourceConfig;
  }
  
  public function setPostgresDestinationConfig(PostgresDestinationConfig $postgresDestinationConfig)
  {
    $this->postgresDestinationConfig = $postgresDestinationConfig;
  }
  
  public function getPostgresDestinationConfig()
  {
    return $this->postgresDestinationConfig;
  }
}


class_alias(OracleToPostgresConfig::class, 'Google_Service_DatabaseMigrationService_OracleToPostgresConfig');
