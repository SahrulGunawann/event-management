<?php


namespace Google\Service\AdExchangeBuyerII;

class ListClientUsersResponse extends \Google\Collection
{
  protected $collection_key = 'users';
  
  public $nextPageToken;
  protected $usersType = ClientUser::class;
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


class_alias(ListClientUsersResponse::class, 'Google_Service_AdExchangeBuyerII_ListClientUsersResponse');
