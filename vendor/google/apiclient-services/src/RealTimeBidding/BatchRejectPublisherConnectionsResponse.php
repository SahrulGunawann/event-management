<?php


namespace Google\Service\RealTimeBidding;

class BatchRejectPublisherConnectionsResponse extends \Google\Collection
{
  protected $collection_key = 'publisherConnections';
  protected $publisherConnectionsType = PublisherConnection::class;
  protected $publisherConnectionsDataType = 'array';

  
  public function setPublisherConnections($publisherConnections)
  {
    $this->publisherConnections = $publisherConnections;
  }
  
  public function getPublisherConnections()
  {
    return $this->publisherConnections;
  }
}


class_alias(BatchRejectPublisherConnectionsResponse::class, 'Google_Service_RealTimeBidding_BatchRejectPublisherConnectionsResponse');
