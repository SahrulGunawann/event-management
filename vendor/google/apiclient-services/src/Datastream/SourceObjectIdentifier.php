<?php


namespace Google\Service\Datastream;

class SourceObjectIdentifier extends \Google\Model
{
  protected $mongodbIdentifierType = MongodbObjectIdentifier::class;
  protected $mongodbIdentifierDataType = '';
  protected $mysqlIdentifierType = MysqlObjectIdentifier::class;
  protected $mysqlIdentifierDataType = '';
  protected $oracleIdentifierType = OracleObjectIdentifier::class;
  protected $oracleIdentifierDataType = '';
  protected $postgresqlIdentifierType = PostgresqlObjectIdentifier::class;
  protected $postgresqlIdentifierDataType = '';
  protected $salesforceIdentifierType = SalesforceObjectIdentifier::class;
  protected $salesforceIdentifierDataType = '';
  protected $sqlServerIdentifierType = SqlServerObjectIdentifier::class;
  protected $sqlServerIdentifierDataType = '';

  
  public function setMongodbIdentifier(MongodbObjectIdentifier $mongodbIdentifier)
  {
    $this->mongodbIdentifier = $mongodbIdentifier;
  }
  
  public function getMongodbIdentifier()
  {
    return $this->mongodbIdentifier;
  }
  
  public function setMysqlIdentifier(MysqlObjectIdentifier $mysqlIdentifier)
  {
    $this->mysqlIdentifier = $mysqlIdentifier;
  }
  
  public function getMysqlIdentifier()
  {
    return $this->mysqlIdentifier;
  }
  
  public function setOracleIdentifier(OracleObjectIdentifier $oracleIdentifier)
  {
    $this->oracleIdentifier = $oracleIdentifier;
  }
  
  public function getOracleIdentifier()
  {
    return $this->oracleIdentifier;
  }
  
  public function setPostgresqlIdentifier(PostgresqlObjectIdentifier $postgresqlIdentifier)
  {
    $this->postgresqlIdentifier = $postgresqlIdentifier;
  }
  
  public function getPostgresqlIdentifier()
  {
    return $this->postgresqlIdentifier;
  }
  
  public function setSalesforceIdentifier(SalesforceObjectIdentifier $salesforceIdentifier)
  {
    $this->salesforceIdentifier = $salesforceIdentifier;
  }
  
  public function getSalesforceIdentifier()
  {
    return $this->salesforceIdentifier;
  }
  
  public function setSqlServerIdentifier(SqlServerObjectIdentifier $sqlServerIdentifier)
  {
    $this->sqlServerIdentifier = $sqlServerIdentifier;
  }
  
  public function getSqlServerIdentifier()
  {
    return $this->sqlServerIdentifier;
  }
}


class_alias(SourceObjectIdentifier::class, 'Google_Service_Datastream_SourceObjectIdentifier');
