<?php


namespace Google\Service\GamesManagement;

class Player extends \Google\Model
{
  
  public $avatarImageUrl;
  
  public $bannerUrlLandscape;
  
  public $bannerUrlPortrait;
  
  public $displayName;
  protected $experienceInfoType = GamesPlayerExperienceInfoResource::class;
  protected $experienceInfoDataType = '';
  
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
  
  public function setExperienceInfo(GamesPlayerExperienceInfoResource $experienceInfo)
  {
    $this->experienceInfo = $experienceInfo;
  }
  
  public function getExperienceInfo()
  {
    return $this->experienceInfo;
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


class_alias(Player::class, 'Google_Service_GamesManagement_Player');
