<?php


namespace Google\Service\IdentityToolkit;

class GetAccountInfoResponse extends \Google\Collection
{
  protected $collection_key = 'users';
  
  public $kind;
  protected $usersType = UserInfo::class;
  protected $usersDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setUsers($users)
  {
    $this->users = $users;
  }
  
  public function getUsers()
  {
    return $this->users;
  }
}


class_alias(GetAccountInfoResponse::class, 'Google_Service_IdentityToolkit_GetAccountInfoResponse');
