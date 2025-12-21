<?php


namespace Google\Service\Datastream;

class SpecificStartPosition extends \Google\Model
{
  protected $mongodbChangeStreamPositionType = MongodbChangeStreamPosition::class;
  protected $mongodbChangeStreamPositionDataType = '';
  protected $mysqlGtidPositionType = MysqlGtidPosition::class;
  protected $mysqlGtidPositionDataType = '';
  protected $mysqlLogPositionType = MysqlLogPosition::class;
  protected $mysqlLogPositionDataType = '';
  protected $oracleScnPositionType = OracleScnPosition::class;
  protected $oracleScnPositionDataType = '';
  protected $sqlServerLsnPositionType = SqlServerLsnPosition::class;
  protected $sqlServerLsnPositionDataType = '';

  
  public function setMongodbChangeStreamPosition(MongodbChangeStreamPosition $mongodbChangeStreamPosition)
  {
    $this->mongodbChangeStreamPosition = $mongodbChangeStreamPosition;
  }
  
  public function getMongodbChangeStreamPosition()
  {
    return $this->mongodbChangeStreamPosition;
  }
  
  public function setMysqlGtidPosition(MysqlGtidPosition $mysqlGtidPosition)
  {
    $this->mysqlGtidPosition = $mysqlGtidPosition;
  }
  
  public function getMysqlGtidPosition()
  {
    return $this->mysqlGtidPosition;
  }
  
  public function setMysqlLogPosition(MysqlLogPosition $mysqlLogPosition)
  {
    $this->mysqlLogPosition = $mysqlLogPosition;
  }
  
  public function getMysqlLogPosition()
  {
    return $this->mysqlLogPosition;
  }
  
  public function setOracleScnPosition(OracleScnPosition $oracleScnPosition)
  {
    $this->oracleScnPosition = $oracleScnPosition;
  }
  
  public function getOracleScnPosition()
  {
    return $this->oracleScnPosition;
  }
  
  public function setSqlServerLsnPosition(SqlServerLsnPosition $sqlServerLsnPosition)
  {
    $this->sqlServerLsnPosition = $sqlServerLsnPosition;
  }
  
  public function getSqlServerLsnPosition()
  {
    return $this->sqlServerLsnPosition;
  }
}


class_alias(SpecificStartPosition::class, 'Google_Service_Datastream_SpecificStartPosition');
