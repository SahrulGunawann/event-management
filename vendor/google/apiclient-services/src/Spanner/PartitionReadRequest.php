<?php


namespace Google\Service\Spanner;

class PartitionReadRequest extends \Google\Collection
{
  protected $collection_key = 'columns';
  
  public $columns;
  
  public $index;
  protected $keySetType = KeySet::class;
  protected $keySetDataType = '';
  protected $partitionOptionsType = PartitionOptions::class;
  protected $partitionOptionsDataType = '';
  
  public $table;
  protected $transactionType = TransactionSelector::class;
  protected $transactionDataType = '';

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setKeySet(KeySet $keySet)
  {
    $this->keySet = $keySet;
  }
  
  public function getKeySet()
  {
    return $this->keySet;
  }
  
  public function setPartitionOptions(PartitionOptions $partitionOptions)
  {
    $this->partitionOptions = $partitionOptions;
  }
  
  public function getPartitionOptions()
  {
    return $this->partitionOptions;
  }
  
  public function setTable($table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
  
  public function setTransaction(TransactionSelector $transaction)
  {
    $this->transaction = $transaction;
  }
  
  public function getTransaction()
  {
    return $this->transaction;
  }
}


class_alias(PartitionReadRequest::class, 'Google_Service_Spanner_PartitionReadRequest');
