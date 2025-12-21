<?php


namespace Google\Service\Eventarc;

class ListChannelsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $channelsType = Channel::class;
  protected $channelsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setChannels($channels)
  {
    $this->channels = $channels;
  }
  
  public function getChannels()
  {
    return $this->channels;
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


class_alias(ListChannelsResponse::class, 'Google_Service_Eventarc_ListChannelsResponse');
