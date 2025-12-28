<?php


namespace Google\Service\Datastore;

class BeginTransactionRequest extends \Google\Model
{
  
  public $databaseId;
  protected $transactionOptionsType = TransactionOptions::class;
  protected $transactionOptionsDataType = '';

  
  public function setDatabaseId($databaseId)
  {
    $this->databaseId = $databaseId;
  }
  
  public function getDatabaseId()
  {
    return $this->databaseId;
  }
  
  public function setTransactionOptions(TransactionOptions $transactionOptions)
  {
    $this->transactionOptions = $transactionOptions;
  }
  
  public function getTransactionOptions()
  {
    return $this->transactionOptions;
  }
}


class_alias(BeginTransactionRequest::class, 'Google_Service_Datastore_BeginTransactionRequest');
