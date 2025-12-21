<?php


namespace Google\Service\MigrationCenterAPI;

class DatabaseDeploymentDetails extends \Google\Model
{
  protected $aggregatedStatsType = DatabaseDeploymentDetailsAggregatedStats::class;
  protected $aggregatedStatsDataType = '';
  protected $awsRdsType = AwsRds::class;
  protected $awsRdsDataType = '';
  
  public $edition;
  
  public $generatedId;
  
  public $manualUniqueId;
  protected $mysqlType = MysqlDatabaseDeployment::class;
  protected $mysqlDataType = '';
  protected $postgresqlType = PostgreSqlDatabaseDeployment::class;
  protected $postgresqlDataType = '';
  protected $sqlServerType = SqlServerDatabaseDeployment::class;
  protected $sqlServerDataType = '';
  protected $topologyType = DatabaseDeploymentTopology::class;
  protected $topologyDataType = '';
  
  public $version;

  
  public function setAggregatedStats(DatabaseDeploymentDetailsAggregatedStats $aggregatedStats)
  {
    $this->aggregatedStats = $aggregatedStats;
  }
  
  public function getAggregatedStats()
  {
    return $this->aggregatedStats;
  }
  
  public function setAwsRds(AwsRds $awsRds)
  {
    $this->awsRds = $awsRds;
  }
  
  public function getAwsRds()
  {
    return $this->awsRds;
  }
  
  public function setEdition($edition)
  {
    $this->edition = $edition;
  }
  
  public function getEdition()
  {
    return $this->edition;
  }
  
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
  
  public function setMysql(MysqlDatabaseDeployment $mysql)
  {
    $this->mysql = $mysql;
  }
  
  public function getMysql()
  {
    return $this->mysql;
  }
  
  public function setPostgresql(PostgreSqlDatabaseDeployment $postgresql)
  {
    $this->postgresql = $postgresql;
  }
  
  public function getPostgresql()
  {
    return $this->postgresql;
  }
  
  public function setSqlServer(SqlServerDatabaseDeployment $sqlServer)
  {
    $this->sqlServer = $sqlServer;
  }
  
  public function getSqlServer()
  {
    return $this->sqlServer;
  }
  
  public function setTopology(DatabaseDeploymentTopology $topology)
  {
    $this->topology = $topology;
  }
  
  public function getTopology()
  {
    return $this->topology;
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


class_alias(DatabaseDeploymentDetails::class, 'Google_Service_MigrationCenterAPI_DatabaseDeploymentDetails');
