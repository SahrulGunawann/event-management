<?php


namespace Google\Service\Spanner;

class RollbackRequest extends \Google\Model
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


class_alias(RollbackRequest::class, 'Google_Service_Spanner_RollbackRequest');
