<?php


namespace Google\Service\Datastore;

class CommitRequest extends \Google\Collection
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_TRANSACTIONAL = 'TRANSACTIONAL';
  
  public const MODE_NON_TRANSACTIONAL = 'NON_TRANSACTIONAL';
  protected $collection_key = 'mutations';
  
  public $databaseId;
  
  public $mode;
  protected $mutationsType = Mutation::class;
  protected $mutationsDataType = 'array';
  protected $singleUseTransactionType = TransactionOptions::class;
  protected $singleUseTransactionDataType = '';
  
  public $transaction;

  
  public function setDatabaseId($databaseId)
  {
    $this->databaseId = $databaseId;
  }
  
  public function getDatabaseId()
  {
    return $this->databaseId;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setMutations($mutations)
  {
    $this->mutations = $mutations;
  }
  
  public function getMutations()
  {
    return $this->mutations;
  }
  
  public function setSingleUseTransaction(TransactionOptions $singleUseTransaction)
  {
    $this->singleUseTransaction = $singleUseTransaction;
  }
  
  public function getSingleUseTransaction()
  {
    return $this->singleUseTransaction;
  }
  
  public function setTransaction($transaction)
  {
    $this->transaction = $transaction;
  }
  
  public function getTransaction()
  {
    return $this->transaction;
  }
}


class_alias(CommitRequest::class, 'Google_Service_Datastore_CommitRequest');
