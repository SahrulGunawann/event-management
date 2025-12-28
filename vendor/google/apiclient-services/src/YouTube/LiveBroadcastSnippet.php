<?php


namespace Google\Service\YouTube;

class LiveBroadcastSnippet extends \Google\Model
{
  
  public $actualEndTime;
  
  public $actualStartTime;
  
  public $channelId;
  
  public $description;
  
  public $isDefaultBroadcast;
  
  public $liveChatId;
  
  public $publishedAt;
  
  public $scheduledEndTime;
  
  public $scheduledStartTime;
  protected $thumbnailsType = ThumbnailDetails::class;
  protected $thumbnailsDataType = '';
  
  public $title;

  
  public function setActualEndTime($actualEndTime)
  {
    $this->actualEndTime = $actualEndTime;
  }
  
  public function getActualEndTime()
  {
    return $this->actualEndTime;
  }
  
  public function setActualStartTime($actualStartTime)
  {
    $this->actualStartTime = $actualStartTime;
  }
  
  public function getActualStartTime()
  {
    return $this->actualStartTime;
  }
  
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
  
  public function setIsDefaultBroadcast($isDefaultBroadcast)
  {
    $this->isDefaultBroadcast = $isDefaultBroadcast;
  }
  
  public function getIsDefaultBroadcast()
  {
    return $this->isDefaultBroadcast;
  }
  
  public function setLiveChatId($liveChatId)
  {
    $this->liveChatId = $liveChatId;
  }
  
  public function getLiveChatId()
  {
    return $this->liveChatId;
  }
  
  public function setPublishedAt($publishedAt)
  {
    $this->publishedAt = $publishedAt;
  }
  
  public function getPublishedAt()
  {
    return $this->publishedAt;
  }
  
  public function setScheduledEndTime($scheduledEndTime)
  {
    $this->scheduledEndTime = $scheduledEndTime;
  }
  
  public function getScheduledEndTime()
  {
    return $this->scheduledEndTime;
  }
  
  public function setScheduledStartTime($scheduledStartTime)
  {
    $this->scheduledStartTime = $scheduledStartTime;
  }
  
  public function getScheduledStartTime()
  {
    return $this->scheduledStartTime;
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


class_alias(LiveBroadcastSnippet::class, 'Google_Service_YouTube_LiveBroadcastSnippet');
