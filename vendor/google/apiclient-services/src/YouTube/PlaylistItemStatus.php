<?php


namespace Google\Service\YouTube;

class PlaylistItemStatus extends \Google\Model
{
  public const PRIVACY_STATUS_public = 'public';
  public const PRIVACY_STATUS_unlisted = 'unlisted';
  public const PRIVACY_STATUS_private = 'private';
  
  public $privacyStatus;

  
  public function setPrivacyStatus($privacyStatus)
  {
    $this->privacyStatus = $privacyStatus;
  }
  
  public function getPrivacyStatus()
  {
    return $this->privacyStatus;
  }
}


class_alias(PlaylistItemStatus::class, 'Google_Service_YouTube_PlaylistItemStatus');
