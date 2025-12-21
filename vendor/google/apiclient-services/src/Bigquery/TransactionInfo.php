<?php


namespace Google\Service\Bigquery;

class TransactionInfo extends \Google\Model
{
  
  public $transactionId;

  
  public function setTransactionId($transactionId)
  {
    $this->transactionId = $transactionId;
  }
  
  public function getTransactionId()
  {
    return $this->transactionId;
  }
}


class_alias(TransactionInfo::class, 'Google_Service_Bigquery_TransactionInfo');
