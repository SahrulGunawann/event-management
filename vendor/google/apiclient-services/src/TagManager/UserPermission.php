<?php


namespace Google\Service\TagManager;

class UserPermission extends \Google\Collection
{
  protected $collection_key = 'containerAccess';
  protected $accountAccessType = AccountAccess::class;
  protected $accountAccessDataType = '';
  
  public $accountId;
  protected $containerAccessType = ContainerAccess::class;
  protected $containerAccessDataType = 'array';
  
  public $emailAddress;
  
  public $path;

  
  public function setAccountAccess(AccountAccess $accountAccess)
  {
    $this->accountAccess = $accountAccess;
  }
  
  public function getAccountAccess()
  {
    return $this->accountAccess;
  }
  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setContainerAccess($containerAccess)
  {
    $this->containerAccess = $containerAccess;
  }
  
  public function getContainerAccess()
  {
    return $this->containerAccess;
  }
  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(UserPermission::class, 'Google_Service_TagManager_UserPermission');
