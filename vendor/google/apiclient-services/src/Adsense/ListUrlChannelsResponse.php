<?php


namespace Google\Service\Adsense;

class ListUrlChannelsResponse extends \Google\Collection
{
  protected $collection_key = 'urlChannels';
  
  public $nextPageToken;
  protected $urlChannelsType = UrlChannel::class;
  protected $urlChannelsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUrlChannels($urlChannels)
  {
    $this->urlChannels = $urlChannels;
  }
  
  public function getUrlChannels()
  {
    return $this->urlChannels;
  }
}


class_alias(ListUrlChannelsResponse::class, 'Google_Service_Adsense_ListUrlChannelsResponse');
