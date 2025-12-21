<?php


namespace Google\Service\AnalyticsReporting;

class TransactionData extends \Google\Model
{
  
  public $transactionId;
  public $transactionRevenue;
  public $transactionShipping;
  public $transactionTax;

  
  public function setTransactionId($transactionId)
  {
    $this->transactionId = $transactionId;
  }
  
  public function getTransactionId()
  {
    return $this->transactionId;
  }
  public function setTransactionRevenue($transactionRevenue)
  {
    $this->transactionRevenue = $transactionRevenue;
  }
  public function getTransactionRevenue()
  {
    return $this->transactionRevenue;
  }
  public function setTransactionShipping($transactionShipping)
  {
    $this->transactionShipping = $transactionShipping;
  }
  public function getTransactionShipping()
  {
    return $this->transactionShipping;
  }
  public function setTransactionTax($transactionTax)
  {
    $this->transactionTax = $transactionTax;
  }
  public function getTransactionTax()
  {
    return $this->transactionTax;
  }
}


class_alias(TransactionData::class, 'Google_Service_AnalyticsReporting_TransactionData');
