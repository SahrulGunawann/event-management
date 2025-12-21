<?php


namespace Google\Service\RealTimeBidding;

class ListUserListsResponse extends \Google\Collection
{
  protected $collection_key = 'userLists';
  
  public $nextPageToken;
  protected $userListsType = UserList::class;
  protected $userListsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUserLists($userLists)
  {
    $this->userLists = $userLists;
  }
  
  public function getUserLists()
  {
    return $this->userLists;
  }
}


class_alias(ListUserListsResponse::class, 'Google_Service_RealTimeBidding_ListUserListsResponse');
