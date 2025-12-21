<?php


namespace Google\Service\TagManager;

class ListClientsResponse extends \Google\Collection
{
  protected $collection_key = 'client';
  protected $clientType = Client::class;
  protected $clientDataType = 'array';
  
  public $nextPageToken;

  
  public function setClient($client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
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


class_alias(ListClientsResponse::class, 'Google_Service_TagManager_ListClientsResponse');
