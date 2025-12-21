<?php


namespace Google\Service\Spanner;

class ReadRequest extends \Google\Collection
{
  
  public const LOCK_HINT_LOCK_HINT_UNSPECIFIED = 'LOCK_HINT_UNSPECIFIED';
  
  public const LOCK_HINT_LOCK_HINT_SHARED = 'LOCK_HINT_SHARED';
  
  public const LOCK_HINT_LOCK_HINT_EXCLUSIVE = 'LOCK_HINT_EXCLUSIVE';
  
  public const ORDER_BY_ORDER_BY_UNSPECIFIED = 'ORDER_BY_UNSPECIFIED';
  
  public const ORDER_BY_ORDER_BY_PRIMARY_KEY = 'ORDER_BY_PRIMARY_KEY';
  
  public const ORDER_BY_ORDER_BY_NO_ORDER = 'ORDER_BY_NO_ORDER';
  protected $collection_key = 'columns';
  
  public $columns;
  
  public $dataBoostEnabled;
  protected $directedReadOptionsType = DirectedReadOptions::class;
  protected $directedReadOptionsDataType = '';
  
  public $index;
  protected $keySetType = KeySet::class;
  protected $keySetDataType = '';
  
  public $limit;
  
  public $lockHint;
  
  public $orderBy;
  
  public $partitionToken;
  protected $requestOptionsType = RequestOptions::class;
  protected $requestOptionsDataType = '';
  
  public $resumeToken;
  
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
  
  public function setDataBoostEnabled($dataBoostEnabled)
  {
    $this->dataBoostEnabled = $dataBoostEnabled;
  }
  
  public function getDataBoostEnabled()
  {
    return $this->dataBoostEnabled;
  }
  
  public function setDirectedReadOptions(DirectedReadOptions $directedReadOptions)
  {
    $this->directedReadOptions = $directedReadOptions;
  }
  
  public function getDirectedReadOptions()
  {
    return $this->directedReadOptions;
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
  
  public function setLimit($limit)
  {
    $this->limit = $limit;
  }
  
  public function getLimit()
  {
    return $this->limit;
  }
  
  public function setLockHint($lockHint)
  {
    $this->lockHint = $lockHint;
  }
  
  public function getLockHint()
  {
    return $this->lockHint;
  }
  
  public function setOrderBy($orderBy)
  {
    $this->orderBy = $orderBy;
  }
  
  public function getOrderBy()
  {
    return $this->orderBy;
  }
  
  public function setPartitionToken($partitionToken)
  {
    $this->partitionToken = $partitionToken;
  }
  
  public function getPartitionToken()
  {
    return $this->partitionToken;
  }
  
  public function setRequestOptions(RequestOptions $requestOptions)
  {
    $this->requestOptions = $requestOptions;
  }
  
  public function getRequestOptions()
  {
    return $this->requestOptions;
  }
  
  public function setResumeToken($resumeToken)
  {
    $this->resumeToken = $resumeToken;
  }
  
  public function getResumeToken()
  {
    return $this->resumeToken;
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


class_alias(ReadRequest::class, 'Google_Service_Spanner_ReadRequest');
