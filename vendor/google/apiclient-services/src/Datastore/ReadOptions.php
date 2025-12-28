<?php


namespace Google\Service\Datastore;

class ReadOptions extends \Google\Model
{
  
  public const READ_CONSISTENCY_READ_CONSISTENCY_UNSPECIFIED = 'READ_CONSISTENCY_UNSPECIFIED';
  
  public const READ_CONSISTENCY_STRONG = 'STRONG';
  
  public const READ_CONSISTENCY_EVENTUAL = 'EVENTUAL';
  protected $newTransactionType = TransactionOptions::class;
  protected $newTransactionDataType = '';
  
  public $readConsistency;
  
  public $readTime;
  
  public $transaction;

  
  public function setNewTransaction(TransactionOptions $newTransaction)
  {
    $this->newTransaction = $newTransaction;
  }
  
  public function getNewTransaction()
  {
    return $this->newTransaction;
  }
  
  public function setReadConsistency($readConsistency)
  {
    $this->readConsistency = $readConsistency;
  }
  
  public function getReadConsistency()
  {
    return $this->readConsistency;
  }
  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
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


class_alias(ReadOptions::class, 'Google_Service_Datastore_ReadOptions');
