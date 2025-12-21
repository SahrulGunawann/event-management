<?php


namespace Google\Service\YouTube;

class PlaylistStatus extends \Google\Model
{
  public const PODCAST_STATUS_enabled = 'enabled';
  public const PODCAST_STATUS_disabled = 'disabled';
  public const PRIVACY_STATUS_public = 'public';
  public const PRIVACY_STATUS_unlisted = 'unlisted';
  public const PRIVACY_STATUS_private = 'private';
  
  public $podcastStatus;
  
  public $privacyStatus;

  
  public function setPodcastStatus($podcastStatus)
  {
    $this->podcastStatus = $podcastStatus;
  }
  
  public function getPodcastStatus()
  {
    return $this->podcastStatus;
  }
  
  public function setPrivacyStatus($privacyStatus)
  {
    $this->privacyStatus = $privacyStatus;
  }
  
  public function getPrivacyStatus()
  {
    return $this->privacyStatus;
  }
}


class_alias(PlaylistStatus::class, 'Google_Service_YouTube_PlaylistStatus');
