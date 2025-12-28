<?php


namespace Google\Service\ShoppingContent;

class AccountsAuthInfoResponse extends \Google\Collection
{
  protected $collection_key = 'accountIdentifiers';
  protected $accountIdentifiersType = AccountIdentifier::class;
  protected $accountIdentifiersDataType = 'array';
  
  public $kind;

  
  public function setAccountIdentifiers($accountIdentifiers)
  {
    $this->accountIdentifiers = $accountIdentifiers;
  }
  
  public function getAccountIdentifiers()
  {
    return $this->accountIdentifiers;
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


class_alias(AccountsAuthInfoResponse::class, 'Google_Service_ShoppingContent_AccountsAuthInfoResponse');
