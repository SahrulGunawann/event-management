<?php


namespace Google\Service\Firestore;

class BeginTransactionResponse extends \Google\Model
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


class_alias(BeginTransactionResponse::class, 'Google_Service_Firestore_BeginTransactionResponse');
