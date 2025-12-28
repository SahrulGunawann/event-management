<?php


namespace Google\Service\VersionHistory;

class ListChannelsResponse extends \Google\Collection
{
  protected $collection_key = 'channels';
  protected $channelsType = Channel::class;
  protected $channelsDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(ListChannelsResponse::class, 'Google_Service_VersionHistory_ListChannelsResponse');
