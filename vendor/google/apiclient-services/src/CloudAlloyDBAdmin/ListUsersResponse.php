<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ListUsersResponse extends \Google\Collection
{
  protected $collection_key = 'users';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $usersType = User::class;
  protected $usersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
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


class_alias(ListUsersResponse::class, 'Google_Service_CloudAlloyDBAdmin_ListUsersResponse');
