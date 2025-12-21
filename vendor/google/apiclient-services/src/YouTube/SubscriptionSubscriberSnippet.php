<?php


namespace Google\Service\YouTube;

class SubscriptionSubscriberSnippet extends \Google\Model
{
  
  public $channelId;
  
  public $description;
  protected $thumbnailsType = ThumbnailDetails::class;
  protected $thumbnailsDataType = '';
  
  public $title;

  
  public function setChannelId($channelId)
  {
    $this->channelId = $channelId;
  }
  
  public function getChannelId()
  {
    return $this->channelId;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setThumbnails(ThumbnailDetails $thumbnails)
  {
    $this->thumbnails = $thumbnails;
  }
  
  public function getThumbnails()
  {
    return $this->thumbnails;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(SubscriptionSubscriberSnippet::class, 'Google_Service_YouTube_SubscriptionSubscriberSnippet');
