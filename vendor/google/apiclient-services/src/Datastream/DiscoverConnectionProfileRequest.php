<?php


namespace Google\Service\Datastream;

class DiscoverConnectionProfileRequest extends \Google\Model
{
  protected $connectionProfileType = ConnectionProfile::class;
  protected $connectionProfileDataType = '';
  
  public $connectionProfileName;
  
  public $fullHierarchy;
  
  public $hierarchyDepth;
  protected $mongodbClusterType = MongodbCluster::class;
  protected $mongodbClusterDataType = '';
  protected $mysqlRdbmsType = MysqlRdbms::class;
  protected $mysqlRdbmsDataType = '';
  protected $oracleRdbmsType = OracleRdbms::class;
  protected $oracleRdbmsDataType = '';
  protected $postgresqlRdbmsType = PostgresqlRdbms::class;
  protected $postgresqlRdbmsDataType = '';
  protected $salesforceOrgType = SalesforceOrg::class;
  protected $salesforceOrgDataType = '';
  protected $sqlServerRdbmsType = SqlServerRdbms::class;
  protected $sqlServerRdbmsDataType = '';

  
  public function setConnectionProfile(ConnectionProfile $connectionProfile)
  {
    $this->connectionProfile = $connectionProfile;
  }
  
  public function getConnectionProfile()
  {
    return $this->connectionProfile;
  }
  
  public function setConnectionProfileName($connectionProfileName)
  {
    $this->connectionProfileName = $connectionProfileName;
  }
  
  public function getConnectionProfileName()
  {
    return $this->connectionProfileName;
  }
  
  public function setFullHierarchy($fullHierarchy)
  {
    $this->fullHierarchy = $fullHierarchy;
  }
  
  public function getFullHierarchy()
  {
    return $this->fullHierarchy;
  }
  
  public function setHierarchyDepth($hierarchyDepth)
  {
    $this->hierarchyDepth = $hierarchyDepth;
  }
  
  public function getHierarchyDepth()
  {
    return $this->hierarchyDepth;
  }
  
  public function setMongodbCluster(MongodbCluster $mongodbCluster)
  {
    $this->mongodbCluster = $mongodbCluster;
  }
  
  public function getMongodbCluster()
  {
    return $this->mongodbCluster;
  }
  
  public function setMysqlRdbms(MysqlRdbms $mysqlRdbms)
  {
    $this->mysqlRdbms = $mysqlRdbms;
  }
  
  public function getMysqlRdbms()
  {
    return $this->mysqlRdbms;
  }
  
  public function setOracleRdbms(OracleRdbms $oracleRdbms)
  {
    $this->oracleRdbms = $oracleRdbms;
  }
  
  public function getOracleRdbms()
  {
    return $this->oracleRdbms;
  }
  
  public function setPostgresqlRdbms(PostgresqlRdbms $postgresqlRdbms)
  {
    $this->postgresqlRdbms = $postgresqlRdbms;
  }
  
  public function getPostgresqlRdbms()
  {
    return $this->postgresqlRdbms;
  }
  
  public function setSalesforceOrg(SalesforceOrg $salesforceOrg)
  {
    $this->salesforceOrg = $salesforceOrg;
  }
  
  public function getSalesforceOrg()
  {
    return $this->salesforceOrg;
  }
  
  public function setSqlServerRdbms(SqlServerRdbms $sqlServerRdbms)
  {
    $this->sqlServerRdbms = $sqlServerRdbms;
  }
  
  public function getSqlServerRdbms()
  {
    return $this->sqlServerRdbms;
  }
}


class_alias(DiscoverConnectionProfileRequest::class, 'Google_Service_Datastream_DiscoverConnectionProfileRequest');
