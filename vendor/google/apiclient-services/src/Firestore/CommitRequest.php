<?php


namespace Google\Service\Firestore;

class CommitRequest extends \Google\Collection
{
  protected $collection_key = 'writes';
  
  public $transaction;
  protected $writesType = Write::class;
  protected $writesDataType = 'array';

  
  public function setTransaction($transaction)
  {
    $this->transaction = $transaction;
  }
  
  public function getTransaction()
  {
    return $this->transaction;
  }
  
  public function setWrites($writes)
  {
    $this->writes = $writes;
  }
  
  public function getWrites()
  {
    return $this->writes;
  }
}


class_alias(CommitRequest::class, 'Google_Service_Firestore_CommitRequest');
