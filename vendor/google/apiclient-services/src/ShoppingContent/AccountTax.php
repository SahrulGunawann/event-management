<?php


namespace Google\Service\ShoppingContent;

class AccountTax extends \Google\Collection
{
  protected $collection_key = 'rules';
  
  public $accountId;
  
  public $kind;
  protected $rulesType = AccountTaxTaxRule::class;
  protected $rulesDataType = 'array';

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
}


class_alias(AccountTax::class, 'Google_Service_ShoppingContent_AccountTax');
