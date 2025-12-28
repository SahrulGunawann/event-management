<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class ListClientUsersResponse extends \Google\Collection
{
  protected $collection_key = 'clientUsers';
  protected $clientUsersType = ClientUser::class;
  protected $clientUsersDataType = 'array';
  
  public $nextPageToken;

  
  public function setClientUsers($clientUsers)
  {
    $this->clientUsers = $clientUsers;
  }
  
  public function getClientUsers()
  {
    return $this->clientUsers;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListClientUsersResponse::class, 'Google_Service_AuthorizedBuyersMarketplace_ListClientUsersResponse');
