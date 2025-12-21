<?php


namespace Google\Service\HangoutsChat;

class ListCustomEmojisResponse extends \Google\Collection
{
  protected $collection_key = 'customEmojis';
  protected $customEmojisType = CustomEmoji::class;
  protected $customEmojisDataType = 'array';
  
  public $nextPageToken;

  
  public function setCustomEmojis($customEmojis)
  {
    $this->customEmojis = $customEmojis;
  }
  
  public function getCustomEmojis()
  {
    return $this->customEmojis;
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


class_alias(ListCustomEmojisResponse::class, 'Google_Service_HangoutsChat_ListCustomEmojisResponse');
