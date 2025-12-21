<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1CreditDeveloperBalanceRequest extends \Google\Model
{
  protected $transactionAmountType = GoogleTypeMoney::class;
  protected $transactionAmountDataType = '';
  
  public $transactionId;

  
  public function setTransactionAmount(GoogleTypeMoney $transactionAmount)
  {
    $this->transactionAmount = $transactionAmount;
  }
  
  public function getTransactionAmount()
  {
    return $this->transactionAmount;
  }
  
  public function setTransactionId($transactionId)
  {
    $this->transactionId = $transactionId;
  }
  
  public function getTransactionId()
  {
    return $this->transactionId;
  }
}


class_alias(GoogleCloudApigeeV1CreditDeveloperBalanceRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1CreditDeveloperBalanceRequest');
