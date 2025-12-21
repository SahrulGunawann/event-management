<?php


namespace Google\Service\YouTube;

class PlaylistSnippet extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $channelId;
  
  public $channelTitle;
  
  public $defaultLanguage;
  
  public $description;
  protected $localizedType = PlaylistLocalization::class;
  protected $localizedDataType = '';
  
  public $publishedAt;
  
  public $tags;
  
  public $thumbnailVideoId;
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
  
  public function setLocalized(PlaylistLocalization $localized)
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
  
  public function setThumbnailVideoId($thumbnailVideoId)
  {
    $this->thumbnailVideoId = $thumbnailVideoId;
  }
  
  public function getThumbnailVideoId()
  {
    return $this->thumbnailVideoId;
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


class_alias(PlaylistSnippet::class, 'Google_Service_YouTube_PlaylistSnippet');
