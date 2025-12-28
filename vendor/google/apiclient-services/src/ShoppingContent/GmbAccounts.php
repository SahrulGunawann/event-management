<?php


namespace Google\Service\ShoppingContent;

class GmbAccounts extends \Google\Collection
{
  protected $collection_key = 'gmbAccounts';
  
  public $accountId;
  protected $gmbAccountsType = GmbAccountsGmbAccount::class;
  protected $gmbAccountsDataType = 'array';

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setGmbAccounts($gmbAccounts)
  {
    $this->gmbAccounts = $gmbAccounts;
  }
  
  public function getGmbAccounts()
  {
    return $this->gmbAccounts;
  }
}


class_alias(GmbAccounts::class, 'Google_Service_ShoppingContent_GmbAccounts');
