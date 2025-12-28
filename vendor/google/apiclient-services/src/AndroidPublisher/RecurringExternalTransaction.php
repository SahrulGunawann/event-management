<?php


namespace Google\Service\AndroidPublisher;

class RecurringExternalTransaction extends \Google\Model
{
  
  public const MIGRATED_TRANSACTION_PROGRAM_EXTERNAL_TRANSACTION_PROGRAM_UNSPECIFIED = 'EXTERNAL_TRANSACTION_PROGRAM_UNSPECIFIED';
  
  public const MIGRATED_TRANSACTION_PROGRAM_USER_CHOICE_BILLING = 'USER_CHOICE_BILLING';
  
  public const MIGRATED_TRANSACTION_PROGRAM_ALTERNATIVE_BILLING_ONLY = 'ALTERNATIVE_BILLING_ONLY';
  protected $externalSubscriptionType = ExternalSubscription::class;
  protected $externalSubscriptionDataType = '';
  
  public $externalTransactionToken;
  
  public $initialExternalTransactionId;
  
  public $migratedTransactionProgram;
  protected $otherRecurringProductType = OtherRecurringProduct::class;
  protected $otherRecurringProductDataType = '';

  
  public function setExternalSubscription(ExternalSubscription $externalSubscription)
  {
    $this->externalSubscription = $externalSubscription;
  }
  
  public function getExternalSubscription()
  {
    return $this->externalSubscription;
  }
  
  public function setExternalTransactionToken($externalTransactionToken)
  {
    $this->externalTransactionToken = $externalTransactionToken;
  }
  
  public function getExternalTransactionToken()
  {
    return $this->externalTransactionToken;
  }
  
  public function setInitialExternalTransactionId($initialExternalTransactionId)
  {
    $this->initialExternalTransactionId = $initialExternalTransactionId;
  }
  
  public function getInitialExternalTransactionId()
  {
    return $this->initialExternalTransactionId;
  }
  
  public function setMigratedTransactionProgram($migratedTransactionProgram)
  {
    $this->migratedTransactionProgram = $migratedTransactionProgram;
  }
  
  public function getMigratedTransactionProgram()
  {
    return $this->migratedTransactionProgram;
  }
  
  public function setOtherRecurringProduct(OtherRecurringProduct $otherRecurringProduct)
  {
    $this->otherRecurringProduct = $otherRecurringProduct;
  }
  
  public function getOtherRecurringProduct()
  {
    return $this->otherRecurringProduct;
  }
}


class_alias(RecurringExternalTransaction::class, 'Google_Service_AndroidPublisher_RecurringExternalTransaction');
