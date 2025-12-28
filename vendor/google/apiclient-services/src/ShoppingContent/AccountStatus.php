<?php


namespace Google\Service\ShoppingContent;

class AccountStatus extends \Google\Collection
{
  protected $collection_key = 'products';
  
  public $accountId;
  protected $accountLevelIssuesType = AccountStatusAccountLevelIssue::class;
  protected $accountLevelIssuesDataType = 'array';
  
  public $accountManagement;
  
  public $kind;
  protected $productsType = AccountStatusProducts::class;
  protected $productsDataType = 'array';
  
  public $websiteClaimed;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAccountLevelIssues($accountLevelIssues)
  {
    $this->accountLevelIssues = $accountLevelIssues;
  }
  
  public function getAccountLevelIssues()
  {
    return $this->accountLevelIssues;
  }
  
  public function setAccountManagement($accountManagement)
  {
    $this->accountManagement = $accountManagement;
  }
  
  public function getAccountManagement()
  {
    return $this->accountManagement;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setProducts($products)
  {
    $this->products = $products;
  }
  
  public function getProducts()
  {
    return $this->products;
  }
  
  public function setWebsiteClaimed($websiteClaimed)
  {
    $this->websiteClaimed = $websiteClaimed;
  }
  
  public function getWebsiteClaimed()
  {
    return $this->websiteClaimed;
  }
}


class_alias(AccountStatus::class, 'Google_Service_ShoppingContent_AccountStatus');
