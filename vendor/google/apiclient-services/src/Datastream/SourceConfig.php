<?php


namespace Google\Service\Datastream;

class SourceConfig extends \Google\Model
{
  protected $mongodbSourceConfigType = MongodbSourceConfig::class;
  protected $mongodbSourceConfigDataType = '';
  protected $mysqlSourceConfigType = MysqlSourceConfig::class;
  protected $mysqlSourceConfigDataType = '';
  protected $oracleSourceConfigType = OracleSourceConfig::class;
  protected $oracleSourceConfigDataType = '';
  protected $postgresqlSourceConfigType = PostgresqlSourceConfig::class;
  protected $postgresqlSourceConfigDataType = '';
  protected $salesforceSourceConfigType = SalesforceSourceConfig::class;
  protected $salesforceSourceConfigDataType = '';
  
  public $sourceConnectionProfile;
  protected $sqlServerSourceConfigType = SqlServerSourceConfig::class;
  protected $sqlServerSourceConfigDataType = '';

  
  public function setMongodbSourceConfig(MongodbSourceConfig $mongodbSourceConfig)
  {
    $this->mongodbSourceConfig = $mongodbSourceConfig;
  }
  
  public function getMongodbSourceConfig()
  {
    return $this->mongodbSourceConfig;
  }
  
  public function setMysqlSourceConfig(MysqlSourceConfig $mysqlSourceConfig)
  {
    $this->mysqlSourceConfig = $mysqlSourceConfig;
  }
  
  public function getMysqlSourceConfig()
  {
    return $this->mysqlSourceConfig;
  }
  
  public function setOracleSourceConfig(OracleSourceConfig $oracleSourceConfig)
  {
    $this->oracleSourceConfig = $oracleSourceConfig;
  }
  
  public function getOracleSourceConfig()
  {
    return $this->oracleSourceConfig;
  }
  
  public function setPostgresqlSourceConfig(PostgresqlSourceConfig $postgresqlSourceConfig)
  {
    $this->postgresqlSourceConfig = $postgresqlSourceConfig;
  }
  
  public function getPostgresqlSourceConfig()
  {
    return $this->postgresqlSourceConfig;
  }
  
  public function setSalesforceSourceConfig(SalesforceSourceConfig $salesforceSourceConfig)
  {
    $this->salesforceSourceConfig = $salesforceSourceConfig;
  }
  
  public function getSalesforceSourceConfig()
  {
    return $this->salesforceSourceConfig;
  }
  
  public function setSourceConnectionProfile($sourceConnectionProfile)
  {
    $this->sourceConnectionProfile = $sourceConnectionProfile;
  }
  
  public function getSourceConnectionProfile()
  {
    return $this->sourceConnectionProfile;
  }
  
  public function setSqlServerSourceConfig(SqlServerSourceConfig $sqlServerSourceConfig)
  {
    $this->sqlServerSourceConfig = $sqlServerSourceConfig;
  }
  
  public function getSqlServerSourceConfig()
  {
    return $this->sqlServerSourceConfig;
  }
}


class_alias(SourceConfig::class, 'Google_Service_Datastream_SourceConfig');
