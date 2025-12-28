<?php


namespace Google\Service\DatabaseMigrationService;

class SqlServerToPostgresConfig extends \Google\Model
{
  protected $postgresDestinationConfigType = PostgresDestinationConfig::class;
  protected $postgresDestinationConfigDataType = '';
  protected $sqlserverSourceConfigType = SqlServerSourceConfig::class;
  protected $sqlserverSourceConfigDataType = '';

  
  public function setPostgresDestinationConfig(PostgresDestinationConfig $postgresDestinationConfig)
  {
    $this->postgresDestinationConfig = $postgresDestinationConfig;
  }
  
  public function getPostgresDestinationConfig()
  {
    return $this->postgresDestinationConfig;
  }
  
  public function setSqlserverSourceConfig(SqlServerSourceConfig $sqlserverSourceConfig)
  {
    $this->sqlserverSourceConfig = $sqlserverSourceConfig;
  }
  
  public function getSqlserverSourceConfig()
  {
    return $this->sqlserverSourceConfig;
  }
}


class_alias(SqlServerToPostgresConfig::class, 'Google_Service_DatabaseMigrationService_SqlServerToPostgresConfig');
