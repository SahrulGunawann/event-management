<?php


namespace Google\Service\Eventarc;

class ListChannelConnectionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $channelConnectionsType = ChannelConnection::class;
  protected $channelConnectionsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setChannelConnections($channelConnections)
  {
    $this->channelConnections = $channelConnections;
  }
  
  public function getChannelConnections()
  {
    return $this->channelConnections;
  }
  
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
}


class_alias(ListChannelConnectionsResponse::class, 'Google_Service_Eventarc_ListChannelConnectionsResponse');
