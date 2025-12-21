<?php


namespace Google\Service\Datastream;

class OracleTable extends \Google\Collection
{
  protected $collection_key = 'oracleColumns';
  protected $oracleColumnsType = OracleColumn::class;
  protected $oracleColumnsDataType = 'array';
  
  public $table;

  
  public function setOracleColumns($oracleColumns)
  {
    $this->oracleColumns = $oracleColumns;
  }
  
  public function getOracleColumns()
  {
    return $this->oracleColumns;
  }
  
  public function setTable($table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
}


class_alias(OracleTable::class, 'Google_Service_Datastream_OracleTable');
