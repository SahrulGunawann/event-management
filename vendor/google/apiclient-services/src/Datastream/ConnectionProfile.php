<?php


namespace Google\Service\Datastream;

class ConnectionProfile extends \Google\Model
{
  protected $bigqueryProfileType = BigQueryProfile::class;
  protected $bigqueryProfileDataType = '';
  
  public $createTime;
  
  public $displayName;
  protected $forwardSshConnectivityType = ForwardSshTunnelConnectivity::class;
  protected $forwardSshConnectivityDataType = '';
  protected $gcsProfileType = GcsProfile::class;
  protected $gcsProfileDataType = '';
  
  public $labels;
  protected $mongodbProfileType = MongodbProfile::class;
  protected $mongodbProfileDataType = '';
  protected $mysqlProfileType = MysqlProfile::class;
  protected $mysqlProfileDataType = '';
  
  public $name;
  protected $oracleProfileType = OracleProfile::class;
  protected $oracleProfileDataType = '';
  protected $postgresqlProfileType = PostgresqlProfile::class;
  protected $postgresqlProfileDataType = '';
  protected $privateConnectivityType = PrivateConnectivity::class;
  protected $privateConnectivityDataType = '';
  protected $salesforceProfileType = SalesforceProfile::class;
  protected $salesforceProfileDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  protected $sqlServerProfileType = SqlServerProfile::class;
  protected $sqlServerProfileDataType = '';
  protected $staticServiceIpConnectivityType = StaticServiceIpConnectivity::class;
  protected $staticServiceIpConnectivityDataType = '';
  
  public $updateTime;

  
  public function setBigqueryProfile(BigQueryProfile $bigqueryProfile)
  {
    $this->bigqueryProfile = $bigqueryProfile;
  }
  
  public function getBigqueryProfile()
  {
    return $this->bigqueryProfile;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setForwardSshConnectivity(ForwardSshTunnelConnectivity $forwardSshConnectivity)
  {
    $this->forwardSshConnectivity = $forwardSshConnectivity;
  }
  
  public function getForwardSshConnectivity()
  {
    return $this->forwardSshConnectivity;
  }
  
  public function setGcsProfile(GcsProfile $gcsProfile)
  {
    $this->gcsProfile = $gcsProfile;
  }
  
  public function getGcsProfile()
  {
    return $this->gcsProfile;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMongodbProfile(MongodbProfile $mongodbProfile)
  {
    $this->mongodbProfile = $mongodbProfile;
  }
  
  public function getMongodbProfile()
  {
    return $this->mongodbProfile;
  }
  
  public function setMysqlProfile(MysqlProfile $mysqlProfile)
  {
    $this->mysqlProfile = $mysqlProfile;
  }
  
  public function getMysqlProfile()
  {
    return $this->mysqlProfile;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOracleProfile(OracleProfile $oracleProfile)
  {
    $this->oracleProfile = $oracleProfile;
  }
  
  public function getOracleProfile()
  {
    return $this->oracleProfile;
  }
  
  public function setPostgresqlProfile(PostgresqlProfile $postgresqlProfile)
  {
    $this->postgresqlProfile = $postgresqlProfile;
  }
  
  public function getPostgresqlProfile()
  {
    return $this->postgresqlProfile;
  }
  
  public function setPrivateConnectivity(PrivateConnectivity $privateConnectivity)
  {
    $this->privateConnectivity = $privateConnectivity;
  }
  
  public function getPrivateConnectivity()
  {
    return $this->privateConnectivity;
  }
  
  public function setSalesforceProfile(SalesforceProfile $salesforceProfile)
  {
    $this->salesforceProfile = $salesforceProfile;
  }
  
  public function getSalesforceProfile()
  {
    return $this->salesforceProfile;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSqlServerProfile(SqlServerProfile $sqlServerProfile)
  {
    $this->sqlServerProfile = $sqlServerProfile;
  }
  
  public function getSqlServerProfile()
  {
    return $this->sqlServerProfile;
  }
  
  public function setStaticServiceIpConnectivity(StaticServiceIpConnectivity $staticServiceIpConnectivity)
  {
    $this->staticServiceIpConnectivity = $staticServiceIpConnectivity;
  }
  
  public function getStaticServiceIpConnectivity()
  {
    return $this->staticServiceIpConnectivity;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(ConnectionProfile::class, 'Google_Service_Datastream_ConnectionProfile');
