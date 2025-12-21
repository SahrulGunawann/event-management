<?php


namespace Google\Service\YouTube;

class ChannelSectionSnippet extends \Google\Model
{
  public const STYLE_channelsectionStyleUnspecified = 'channelsectionStyleUnspecified';
  public const STYLE_horizontalRow = 'horizontalRow';
  public const STYLE_verticalList = 'verticalList';
  public const TYPE_channelsectionTypeUndefined = 'channelsectionTypeUndefined';
  public const TYPE_singlePlaylist = 'singlePlaylist';
  public const TYPE_multiplePlaylists = 'multiplePlaylists';
  public const TYPE_popularUploads = 'popularUploads';
  public const TYPE_recentUploads = 'recentUploads';
  
  public const TYPE_likes = 'likes';
  public const TYPE_allPlaylists = 'allPlaylists';
  
  public const TYPE_likedPlaylists = 'likedPlaylists';
  
  public const TYPE_recentPosts = 'recentPosts';
  
  public const TYPE_recentActivity = 'recentActivity';
  public const TYPE_liveEvents = 'liveEvents';
  public const TYPE_upcomingEvents = 'upcomingEvents';
  public const TYPE_completedEvents = 'completedEvents';
  public const TYPE_multipleChannels = 'multipleChannels';
  
  public const TYPE_postedVideos = 'postedVideos';
  
  public const TYPE_postedPlaylists = 'postedPlaylists';
  public const TYPE_subscriptions = 'subscriptions';
  
  public $channelId;
  
  public $defaultLanguage;
  protected $localizedType = ChannelSectionLocalization::class;
  protected $localizedDataType = '';
  
  public $position;
  
  public $style;
  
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
  
  public function setDefaultLanguage($defaultLanguage)
  {
    $this->defaultLanguage = $defaultLanguage;
  }
  
  public function getDefaultLanguage()
  {
    return $this->defaultLanguage;
  }
  
  public function setLocalized(ChannelSectionLocalization $localized)
  {
    $this->localized = $localized;
  }
  
  public function getLocalized()
  {
    return $this->localized;
  }
  
  public function setPosition($position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setStyle($style)
  {
    $this->style = $style;
  }
  
  public function getStyle()
  {
    return $this->style;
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


class_alias(ChannelSectionSnippet::class, 'Google_Service_YouTube_ChannelSectionSnippet');
