<?php


namespace Google\Service\IdentityToolkit;

class DownloadAccountResponse extends \Google\Collection
{
  protected $collection_key = 'users';
  
  public $kind;
  
  public $nextPageToken;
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
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(DownloadAccountResponse::class, 'Google_Service_IdentityToolkit_DownloadAccountResponse');
