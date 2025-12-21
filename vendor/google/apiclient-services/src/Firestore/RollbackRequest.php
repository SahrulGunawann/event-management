<?php


namespace Google\Service\Firestore;

class RollbackRequest extends \Google\Model
{
  
  public $transaction;

  
  public function setTransaction($transaction)
  {
    $this->transaction = $transaction;
  }
  
  public function getTransaction()
  {
    return $this->transaction;
  }
}


class_alias(RollbackRequest::class, 'Google_Service_Firestore_RollbackRequest');
