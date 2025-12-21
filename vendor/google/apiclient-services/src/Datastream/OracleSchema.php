<?php


namespace Google\Service\Datastream;

class OracleSchema extends \Google\Collection
{
  protected $collection_key = 'oracleTables';
  protected $oracleTablesType = OracleTable::class;
  protected $oracleTablesDataType = 'array';
  
  public $schema;

  
  public function setOracleTables($oracleTables)
  {
    $this->oracleTables = $oracleTables;
  }
  
  public function getOracleTables()
  {
    return $this->oracleTables;
  }
  
  public function setSchema($schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
}


class_alias(OracleSchema::class, 'Google_Service_Datastream_OracleSchema');
