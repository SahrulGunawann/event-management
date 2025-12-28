<?php


namespace Google\Service\YouTube;

class LiveStreamSnippet extends \Google\Model
{
  
  public $channelId;
  
  public $description;
  
  public $isDefaultStream;
  
  public $publishedAt;
  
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
  
  public function setIsDefaultStream($isDefaultStream)
  {
    $this->isDefaultStream = $isDefaultStream;
  }
  
  public function getIsDefaultStream()
  {
    return $this->isDefaultStream;
  }
  
  public function setPublishedAt($publishedAt)
  {
    $this->publishedAt = $publishedAt;
  }
  
  public function getPublishedAt()
  {
    return $this->publishedAt;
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


class_alias(LiveStreamSnippet::class, 'Google_Service_YouTube_LiveStreamSnippet');
