<?php


namespace Google\Service\YouTube;

class ActivitySnippet extends \Google\Model
{
  public const TYPE_typeUnspecified = 'typeUnspecified';
  public const TYPE_upload = 'upload';
  public const TYPE_like = 'like';
  public const TYPE_favorite = 'favorite';
  public const TYPE_comment = 'comment';
  public const TYPE_subscription = 'subscription';
  public const TYPE_playlistItem = 'playlistItem';
  public const TYPE_recommendation = 'recommendation';
  public const TYPE_bulletin = 'bulletin';
  public const TYPE_social = 'social';
  public const TYPE_channelItem = 'channelItem';
  public const TYPE_promotedItem = 'promotedItem';
  
  public $channelId;
  
  public $channelTitle;
  
  public $description;
  
  public $groupId;
  
  public $publishedAt;
  protected $thumbnailsType = ThumbnailDetails::class;
  protected $thumbnailsDataType = '';
  
  public $title;
  
  public $type;

  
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
  
  public function setGroupId($groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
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
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ActivitySnippet::class, 'Google_Service_YouTube_ActivitySnippet');
