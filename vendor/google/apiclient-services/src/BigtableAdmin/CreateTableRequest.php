<?php


namespace Google\Service\BigtableAdmin;

class CreateTableRequest extends \Google\Collection
{
  protected $collection_key = 'initialSplits';
  protected $initialSplitsType = Split::class;
  protected $initialSplitsDataType = 'array';
  protected $tableType = Table::class;
  protected $tableDataType = '';
  
  public $tableId;

  
  public function setInitialSplits($initialSplits)
  {
    $this->initialSplits = $initialSplits;
  }
  
  public function getInitialSplits()
  {
    return $this->initialSplits;
  }
  
  public function setTable(Table $table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
  
  public function setTableId($tableId)
  {
    $this->tableId = $tableId;
  }
  
  public function getTableId()
  {
    return $this->tableId;
  }
}


class_alias(CreateTableRequest::class, 'Google_Service_BigtableAdmin_CreateTableRequest');
