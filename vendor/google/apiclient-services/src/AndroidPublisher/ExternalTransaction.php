<?php


namespace Google\Service\AndroidPublisher;

class ExternalTransaction extends \Google\Model
{
  
  public const TRANSACTION_STATE_TRANSACTION_STATE_UNSPECIFIED = 'TRANSACTION_STATE_UNSPECIFIED';
  
  public const TRANSACTION_STATE_TRANSACTION_REPORTED = 'TRANSACTION_REPORTED';
  
  public const TRANSACTION_STATE_TRANSACTION_CANCELED = 'TRANSACTION_CANCELED';
  
  public $createTime;
  protected $currentPreTaxAmountType = Price::class;
  protected $currentPreTaxAmountDataType = '';
  protected $currentTaxAmountType = Price::class;
  protected $currentTaxAmountDataType = '';
  protected $externalOfferDetailsType = ExternalOfferDetails::class;
  protected $externalOfferDetailsDataType = '';
  
  public $externalTransactionId;
  protected $oneTimeTransactionType = OneTimeExternalTransaction::class;
  protected $oneTimeTransactionDataType = '';
  protected $originalPreTaxAmountType = Price::class;
  protected $originalPreTaxAmountDataType = '';
  protected $originalTaxAmountType = Price::class;
  protected $originalTaxAmountDataType = '';
  
  public $packageName;
  protected $recurringTransactionType = RecurringExternalTransaction::class;
  protected $recurringTransactionDataType = '';
  protected $testPurchaseType = ExternalTransactionTestPurchase::class;
  protected $testPurchaseDataType = '';
  
  public $transactionProgramCode;
  
  public $transactionState;
  
  public $transactionTime;
  protected $userTaxAddressType = ExternalTransactionAddress::class;
  protected $userTaxAddressDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCurrentPreTaxAmount(Price $currentPreTaxAmount)
  {
    $this->currentPreTaxAmount = $currentPreTaxAmount;
  }
  
  public function getCurrentPreTaxAmount()
  {
    return $this->currentPreTaxAmount;
  }
  
  public function setCurrentTaxAmount(Price $currentTaxAmount)
  {
    $this->currentTaxAmount = $currentTaxAmount;
  }
  
  public function getCurrentTaxAmount()
  {
    return $this->currentTaxAmount;
  }
  
  public function setExternalOfferDetails(ExternalOfferDetails $externalOfferDetails)
  {
    $this->externalOfferDetails = $externalOfferDetails;
  }
  
  public function getExternalOfferDetails()
  {
    return $this->externalOfferDetails;
  }
  
  public function setExternalTransactionId($externalTransactionId)
  {
    $this->externalTransactionId = $externalTransactionId;
  }
  
  public function getExternalTransactionId()
  {
    return $this->externalTransactionId;
  }
  
  public function setOneTimeTransaction(OneTimeExternalTransaction $oneTimeTransaction)
  {
    $this->oneTimeTransaction = $oneTimeTransaction;
  }
  
  public function getOneTimeTransaction()
  {
    return $this->oneTimeTransaction;
  }
  
  public function setOriginalPreTaxAmount(Price $originalPreTaxAmount)
  {
    $this->originalPreTaxAmount = $originalPreTaxAmount;
  }
  
  public function getOriginalPreTaxAmount()
  {
    return $this->originalPreTaxAmount;
  }
  
  public function setOriginalTaxAmount(Price $originalTaxAmount)
  {
    $this->originalTaxAmount = $originalTaxAmount;
  }
  
  public function getOriginalTaxAmount()
  {
    return $this->originalTaxAmount;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setRecurringTransaction(RecurringExternalTransaction $recurringTransaction)
  {
    $this->recurringTransaction = $recurringTransaction;
  }
  
  public function getRecurringTransaction()
  {
    return $this->recurringTransaction;
  }
  
  public function setTestPurchase(ExternalTransactionTestPurchase $testPurchase)
  {
    $this->testPurchase = $testPurchase;
  }
  
  public function getTestPurchase()
  {
    return $this->testPurchase;
  }
  
  public function setTransactionProgramCode($transactionProgramCode)
  {
    $this->transactionProgramCode = $transactionProgramCode;
  }
  
  public function getTransactionProgramCode()
  {
    return $this->transactionProgramCode;
  }
  
  public function setTransactionState($transactionState)
  {
    $this->transactionState = $transactionState;
  }
  
  public function getTransactionState()
  {
    return $this->transactionState;
  }
  
  public function setTransactionTime($transactionTime)
  {
    $this->transactionTime = $transactionTime;
  }
  
  public function getTransactionTime()
  {
    return $this->transactionTime;
  }
  
  public function setUserTaxAddress(ExternalTransactionAddress $userTaxAddress)
  {
    $this->userTaxAddress = $userTaxAddress;
  }
  
  public function getUserTaxAddress()
  {
    return $this->userTaxAddress;
  }
}


class_alias(ExternalTransaction::class, 'Google_Service_AndroidPublisher_ExternalTransaction');
