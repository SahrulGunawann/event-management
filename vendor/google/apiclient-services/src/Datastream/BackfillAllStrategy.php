<?php


namespace Google\Service\Datastream;

class BackfillAllStrategy extends \Google\Model
{
  protected $mongodbExcludedObjectsType = MongodbCluster::class;
  protected $mongodbExcludedObjectsDataType = '';
  protected $mysqlExcludedObjectsType = MysqlRdbms::class;
  protected $mysqlExcludedObjectsDataType = '';
  protected $oracleExcludedObjectsType = OracleRdbms::class;
  protected $oracleExcludedObjectsDataType = '';
  protected $postgresqlExcludedObjectsType = PostgresqlRdbms::class;
  protected $postgresqlExcludedObjectsDataType = '';
  protected $salesforceExcludedObjectsType = SalesforceOrg::class;
  protected $salesforceExcludedObjectsDataType = '';
  protected $sqlServerExcludedObjectsType = SqlServerRdbms::class;
  protected $sqlServerExcludedObjectsDataType = '';

  
  public function setMongodbExcludedObjects(MongodbCluster $mongodbExcludedObjects)
  {
    $this->mongodbExcludedObjects = $mongodbExcludedObjects;
  }
  
  public function getMongodbExcludedObjects()
  {
    return $this->mongodbExcludedObjects;
  }
  
  public function setMysqlExcludedObjects(MysqlRdbms $mysqlExcludedObjects)
  {
    $this->mysqlExcludedObjects = $mysqlExcludedObjects;
  }
  
  public function getMysqlExcludedObjects()
  {
    return $this->mysqlExcludedObjects;
  }
  
  public function setOracleExcludedObjects(OracleRdbms $oracleExcludedObjects)
  {
    $this->oracleExcludedObjects = $oracleExcludedObjects;
  }
  
  public function getOracleExcludedObjects()
  {
    return $this->oracleExcludedObjects;
  }
  
  public function setPostgresqlExcludedObjects(PostgresqlRdbms $postgresqlExcludedObjects)
  {
    $this->postgresqlExcludedObjects = $postgresqlExcludedObjects;
  }
  
  public function getPostgresqlExcludedObjects()
  {
    return $this->postgresqlExcludedObjects;
  }
  
  public function setSalesforceExcludedObjects(SalesforceOrg $salesforceExcludedObjects)
  {
    $this->salesforceExcludedObjects = $salesforceExcludedObjects;
  }
  
  public function getSalesforceExcludedObjects()
  {
    return $this->salesforceExcludedObjects;
  }
  
  public function setSqlServerExcludedObjects(SqlServerRdbms $sqlServerExcludedObjects)
  {
    $this->sqlServerExcludedObjects = $sqlServerExcludedObjects;
  }
  
  public function getSqlServerExcludedObjects()
  {
    return $this->sqlServerExcludedObjects;
  }
}


class_alias(BackfillAllStrategy::class, 'Google_Service_Datastream_BackfillAllStrategy');
