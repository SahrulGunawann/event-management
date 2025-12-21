<?php


namespace Google\Service\Datastore;

class RollbackRequest extends \Google\Model
{
  
  public $databaseId;
  
  public $transaction;

  
  public function setDatabaseId($databaseId)
  {
    $this->databaseId = $databaseId;
  }
  
  public function getDatabaseId()
  {
    return $this->databaseId;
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


class_alias(RollbackRequest::class, 'Google_Service_Datastore_RollbackRequest');
