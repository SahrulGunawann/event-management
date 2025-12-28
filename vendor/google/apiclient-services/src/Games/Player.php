<?php


namespace Google\Service\Games;

class Player extends \Google\Model
{
  
  public const FRIEND_STATUS_NO_RELATIONSHIP = 'NO_RELATIONSHIP';
  
  public const FRIEND_STATUS_FRIEND = 'FRIEND';
  
  public $avatarImageUrl;
  
  public $bannerUrlLandscape;
  
  public $bannerUrlPortrait;
  
  public $displayName;
  protected $experienceInfoType = PlayerExperienceInfo::class;
  protected $experienceInfoDataType = '';
  
  public $friendStatus;
  
  public $gamePlayerId;
  
  public $kind;
  protected $nameType = PlayerName::class;
  protected $nameDataType = '';
  
  public $originalPlayerId;
  
  public $playerId;
  protected $profileSettingsType = ProfileSettings::class;
  protected $profileSettingsDataType = '';
  
  public $title;

  
  public function setAvatarImageUrl($avatarImageUrl)
  {
    $this->avatarImageUrl = $avatarImageUrl;
  }
  
  public function getAvatarImageUrl()
  {
    return $this->avatarImageUrl;
  }
  
  public function setBannerUrlLandscape($bannerUrlLandscape)
  {
    $this->bannerUrlLandscape = $bannerUrlLandscape;
  }
  
  public function getBannerUrlLandscape()
  {
    return $this->bannerUrlLandscape;
  }
  
  public function setBannerUrlPortrait($bannerUrlPortrait)
  {
    $this->bannerUrlPortrait = $bannerUrlPortrait;
  }
  
  public function getBannerUrlPortrait()
  {
    return $this->bannerUrlPortrait;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExperienceInfo(PlayerExperienceInfo $experienceInfo)
  {
    $this->experienceInfo = $experienceInfo;
  }
  
  public function getExperienceInfo()
  {
    return $this->experienceInfo;
  }
  
  public function setFriendStatus($friendStatus)
  {
    $this->friendStatus = $friendStatus;
  }
  
  public function getFriendStatus()
  {
    return $this->friendStatus;
  }
  
  public function setGamePlayerId($gamePlayerId)
  {
    $this->gamePlayerId = $gamePlayerId;
  }
  
  public function getGamePlayerId()
  {
    return $this->gamePlayerId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName(PlayerName $name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOriginalPlayerId($originalPlayerId)
  {
    $this->originalPlayerId = $originalPlayerId;
  }
  
  public function getOriginalPlayerId()
  {
    return $this->originalPlayerId;
  }
  
  public function setPlayerId($playerId)
  {
    $this->playerId = $playerId;
  }
  
  public function getPlayerId()
  {
    return $this->playerId;
  }
  
  public function setProfileSettings(ProfileSettings $profileSettings)
  {
    $this->profileSettings = $profileSettings;
  }
  
  public function getProfileSettings()
  {
    return $this->profileSettings;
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


class_alias(Player::class, 'Google_Service_Games_Player');
