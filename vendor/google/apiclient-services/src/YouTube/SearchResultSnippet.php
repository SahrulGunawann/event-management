<?php


namespace Google\Service\YouTube;

class SearchResultSnippet extends \Google\Model
{
  public const LIVE_BROADCAST_CONTENT_none = 'none';
  
  public const LIVE_BROADCAST_CONTENT_upcoming = 'upcoming';
  
  public const LIVE_BROADCAST_CONTENT_live = 'live';
  
  public const LIVE_BROADCAST_CONTENT_completed = 'completed';
  
  public $channelId;
  
  public $channelTitle;
  
  public $description;
  
  public $liveBroadcastContent;
  
  public $publishedAt;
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
  
  public function setChannelTitle($channelTitle)
  {
    $this->channelTitle = $channelTitle;
  }
  
  public function getChannelTitle()
  {
    return $this->channelTitle;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLiveBroadcastContent($liveBroadcastContent)
  {
    $this->liveBroadcastContent = $liveBroadcastContent;
  }
  
  public function getLiveBroadcastContent()
  {
    return $this->liveBroadcastContent;
  }
  
  public function setPublishedAt($publishedAt)
  {
    $this->publishedAt = $publishedAt;
  }
  
  public function getPublishedAt()
  {
    return $this->publishedAt;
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


class_alias(SearchResultSnippet::class, 'Google_Service_YouTube_SearchResultSnippet');
