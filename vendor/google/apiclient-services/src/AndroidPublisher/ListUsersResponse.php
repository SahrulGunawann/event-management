<?php


namespace Google\Service\AndroidPublisher;

class ListUsersResponse extends \Google\Collection
{
  protected $collection_key = 'users';
  
  public $nextPageToken;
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
  
  public function setUsers($users)
  {
    $this->users = $users;
  }
  
  public function getUsers()
  {
    return $this->users;
  }
}


class_alias(ListUsersResponse::class, 'Google_Service_AndroidPublisher_ListUsersResponse');
