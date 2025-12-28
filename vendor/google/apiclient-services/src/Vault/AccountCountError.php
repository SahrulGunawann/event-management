<?php


namespace Google\Service\Vault;

class AccountCountError extends \Google\Model
{
  
  public const ERROR_TYPE_ERROR_TYPE_UNSPECIFIED = 'ERROR_TYPE_UNSPECIFIED';
  
  public const ERROR_TYPE_WILDCARD_TOO_BROAD = 'WILDCARD_TOO_BROAD';
  
  public const ERROR_TYPE_TOO_MANY_TERMS = 'TOO_MANY_TERMS';
  
  public const ERROR_TYPE_LOCATION_UNAVAILABLE = 'LOCATION_UNAVAILABLE';
  
  public const ERROR_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const ERROR_TYPE_DEADLINE_EXCEEDED = 'DEADLINE_EXCEEDED';
  protected $accountType = UserInfo::class;
  protected $accountDataType = '';
  
  public $errorType;

  
  public function setAccount(UserInfo $account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setErrorType($errorType)
  {
    $this->errorType = $errorType;
  }
  
  public function getErrorType()
  {
    return $this->errorType;
  }
}


class_alias(AccountCountError::class, 'Google_Service_Vault_AccountCountError');
