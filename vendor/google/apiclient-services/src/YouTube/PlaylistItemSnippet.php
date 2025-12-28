<?php


namespace Google\Service\YouTube;

class PlaylistItemSnippet extends \Google\Model
{
  
  public $channelId;
  
  public $channelTitle;
  
  public $description;
  
  public $playlistId;
  
  public $position;
  
  public $publishedAt;
  protected $resourceIdType = ResourceId::class;
  protected $resourceIdDataType = '';
  protected $thumbnailsType = ThumbnailDetails::class;
  protected $thumbnailsDataType = '';
  
  public $title;
  
  public $videoOwnerChannelId;
  
  public $videoOwnerChannelTitle;

  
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
  
  public function setPlaylistId($playlistId)
  {
    $this->playlistId = $playlistId;
  }
  
  public function getPlaylistId()
  {
    return $this->playlistId;
  }
  
  public function setPosition($position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setPublishedAt($publishedAt)
  {
    $this->publishedAt = $publishedAt;
  }
  
  public function getPublishedAt()
  {
    return $this->publishedAt;
  }
  
  public function setResourceId(ResourceId $resourceId)
  {
    $this->resourceId = $resourceId;
  }
  
  public function getResourceId()
  {
    return $this->resourceId;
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
  
  public function setVideoOwnerChannelId($videoOwnerChannelId)
  {
    $this->videoOwnerChannelId = $videoOwnerChannelId;
  }
  
  public function getVideoOwnerChannelId()
  {
    return $this->videoOwnerChannelId;
  }
  
  public function setVideoOwnerChannelTitle($videoOwnerChannelTitle)
  {
    $this->videoOwnerChannelTitle = $videoOwnerChannelTitle;
  }
  
  public function getVideoOwnerChannelTitle()
  {
    return $this->videoOwnerChannelTitle;
  }
}


class_alias(PlaylistItemSnippet::class, 'Google_Service_YouTube_PlaylistItemSnippet');
