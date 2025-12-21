<?php


namespace Google\Service\YouTube;

class VideoSnippet extends \Google\Collection
{
  public const LIVE_BROADCAST_CONTENT_none = 'none';
  
  public const LIVE_BROADCAST_CONTENT_upcoming = 'upcoming';
  
  public const LIVE_BROADCAST_CONTENT_live = 'live';
  
  public const LIVE_BROADCAST_CONTENT_completed = 'completed';
  protected $collection_key = 'tags';
  
  public $categoryId;
  
  public $channelId;
  
  public $channelTitle;
  
  public $defaultAudioLanguage;
  
  public $defaultLanguage;
  
  public $description;
  
  public $liveBroadcastContent;
  protected $localizedType = VideoLocalization::class;
  protected $localizedDataType = '';
  
  public $publishedAt;
  
  public $tags;
  protected $thumbnailsType = ThumbnailDetails::class;
  protected $thumbnailsDataType = '';
  
  public $title;

  
  public function setCategoryId($categoryId)
  {
    $this->categoryId = $categoryId;
  }
  
  public function getCategoryId()
  {
    return $this->categoryId;
  }
  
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
  
  public function setDefaultAudioLanguage($defaultAudioLanguage)
  {
    $this->defaultAudioLanguage = $defaultAudioLanguage;
  }
  
  public function getDefaultAudioLanguage()
  {
    return $this->defaultAudioLanguage;
  }
  
  public function setDefaultLanguage($defaultLanguage)
  {
    $this->defaultLanguage = $defaultLanguage;
  }
  
  public function getDefaultLanguage()
  {
    return $this->defaultLanguage;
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
  
  public function setLocalized(VideoLocalization $localized)
  {
    $this->localized = $localized;
  }
  
  public function getLocalized()
  {
    return $this->localized;
  }
  
  public function setPublishedAt($publishedAt)
  {
    $this->publishedAt = $publishedAt;
  }
  
  public function getPublishedAt()
  {
    return $this->publishedAt;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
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


class_alias(VideoSnippet::class, 'Google_Service_YouTube_VideoSnippet');
