<?php


namespace Google\Service\ShoppingContent;

class AccountstatusesCustomBatchResponseEntry extends \Google\Model
{
  protected $accountStatusType = AccountStatus::class;
  protected $accountStatusDataType = '';
  
  public $batchId;
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';

  
  public function setAccountStatus(AccountStatus $accountStatus)
  {
    $this->accountStatus = $accountStatus;
  }
  
  public function getAccountStatus()
  {
    return $this->accountStatus;
  }
  
  public function setBatchId($batchId)
  {
    $this->batchId = $batchId;
  }
  
  public function getBatchId()
  {
    return $this->batchId;
  }
  
  public function setErrors(Errors $errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
}


class_alias(AccountstatusesCustomBatchResponseEntry::class, 'Google_Service_ShoppingContent_AccountstatusesCustomBatchResponseEntry');
