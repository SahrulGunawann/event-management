<?php


namespace Google\Service\RealTimeBidding;

class ListPublisherConnectionsResponse extends \Google\Collection
{
  protected $collection_key = 'publisherConnections';
  
  public $nextPageToken;
  protected $publisherConnectionsType = PublisherConnection::class;
  protected $publisherConnectionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPublisherConnections($publisherConnections)
  {
    $this->publisherConnections = $publisherConnections;
  }
  
  public function getPublisherConnections()
  {
    return $this->publisherConnections;
  }
}


class_alias(ListPublisherConnectionsResponse::class, 'Google_Service_RealTimeBidding_ListPublisherConnectionsResponse');
