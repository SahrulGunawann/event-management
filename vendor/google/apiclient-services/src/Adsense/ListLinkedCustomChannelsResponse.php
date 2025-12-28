<?php


namespace Google\Service\Adsense;

class ListLinkedCustomChannelsResponse extends \Google\Collection
{
  protected $collection_key = 'customChannels';
  protected $customChannelsType = CustomChannel::class;
  protected $customChannelsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCustomChannels($customChannels)
  {
    $this->customChannels = $customChannels;
  }
  
  public function getCustomChannels()
  {
    return $this->customChannels;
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


class_alias(ListLinkedCustomChannelsResponse::class, 'Google_Service_Adsense_ListLinkedCustomChannelsResponse');
