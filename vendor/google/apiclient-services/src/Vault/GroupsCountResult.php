<?php


namespace Google\Service\Vault;

class GroupsCountResult extends \Google\Collection
{
  protected $collection_key = 'nonQueryableAccounts';
  protected $accountCountErrorsType = AccountCountError::class;
  protected $accountCountErrorsDataType = 'array';
  protected $accountCountsType = AccountCount::class;
  protected $accountCountsDataType = 'array';
  
  public $matchingAccountsCount;
  
  public $nonQueryableAccounts;
  
  public $queriedAccountsCount;

  
  public function setAccountCountErrors($accountCountErrors)
  {
    $this->accountCountErrors = $accountCountErrors;
  }
  
  public function getAccountCountErrors()
  {
    return $this->accountCountErrors;
  }
  
  public function setAccountCounts($accountCounts)
  {
    $this->accountCounts = $accountCounts;
  }
  
  public function getAccountCounts()
  {
    return $this->accountCounts;
  }
  
  public function setMatchingAccountsCount($matchingAccountsCount)
  {
    $this->matchingAccountsCount = $matchingAccountsCount;
  }
  
  public function getMatchingAccountsCount()
  {
    return $this->matchingAccountsCount;
  }
  
  public function setNonQueryableAccounts($nonQueryableAccounts)
  {
    $this->nonQueryableAccounts = $nonQueryableAccounts;
  }
  
  public function getNonQueryableAccounts()
  {
    return $this->nonQueryableAccounts;
  }
  
  public function setQueriedAccountsCount($queriedAccountsCount)
  {
    $this->queriedAccountsCount = $queriedAccountsCount;
  }
  
  public function getQueriedAccountsCount()
  {
    return $this->queriedAccountsCount;
  }
}


class_alias(GroupsCountResult::class, 'Google_Service_Vault_GroupsCountResult');
