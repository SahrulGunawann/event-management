<?php


namespace Google\Service\Firestore;

class ReadWrite extends \Google\Model
{
  
  public $retryTransaction;

  
  public function setRetryTransaction($retryTransaction)
  {
    $this->retryTransaction = $retryTransaction;
  }
  
  public function getRetryTransaction()
  {
    return $this->retryTransaction;
  }
}


class_alias(ReadWrite::class, 'Google_Service_Firestore_ReadWrite');
