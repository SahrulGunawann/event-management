<?php


namespace Google\Service\ShoppingContent;

class AccounttaxCustomBatchResponseEntry extends \Google\Model
{
  protected $accountTaxType = AccountTax::class;
  protected $accountTaxDataType = '';
  
  public $batchId;
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';
  
  public $kind;

  
  public function setAccountTax(AccountTax $accountTax)
  {
    $this->accountTax = $accountTax;
  }
  
  public function getAccountTax()
  {
    return $this->accountTax;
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
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(AccounttaxCustomBatchResponseEntry::class, 'Google_Service_ShoppingContent_AccounttaxCustomBatchResponseEntry');
