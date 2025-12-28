<?php


namespace Google\Service\CloudSearch;

class UserInfo extends \Google\Model
{
  
  public $driveNotificationAvatarUrl;
  
  public $updaterCountDisplayType;
  
  public $updaterCountToShow;
  
  public $updaterToShowEmail;
  
  public $updaterToShowGaiaId;
  
  public $updaterToShowName;
  protected $updaterToShowUserIdType = UserId::class;
  protected $updaterToShowUserIdDataType = '';

  
  public function setDriveNotificationAvatarUrl($driveNotificationAvatarUrl)
  {
    $this->driveNotificationAvatarUrl = $driveNotificationAvatarUrl;
  }
  
  public function getDriveNotificationAvatarUrl()
  {
    return $this->driveNotificationAvatarUrl;
  }
  
  public function setUpdaterCountDisplayType($updaterCountDisplayType)
  {
    $this->updaterCountDisplayType = $updaterCountDisplayType;
  }
  
  public function getUpdaterCountDisplayType()
  {
    return $this->updaterCountDisplayType;
  }
  
  public function setUpdaterCountToShow($updaterCountToShow)
  {
    $this->updaterCountToShow = $updaterCountToShow;
  }
  
  public function getUpdaterCountToShow()
  {
    return $this->updaterCountToShow;
  }
  
  public function setUpdaterToShowEmail($updaterToShowEmail)
  {
    $this->updaterToShowEmail = $updaterToShowEmail;
  }
  
  public function getUpdaterToShowEmail()
  {
    return $this->updaterToShowEmail;
  }
  
  public function setUpdaterToShowGaiaId($updaterToShowGaiaId)
  {
    $this->updaterToShowGaiaId = $updaterToShowGaiaId;
  }
  
  public function getUpdaterToShowGaiaId()
  {
    return $this->updaterToShowGaiaId;
  }
  
  public function setUpdaterToShowName($updaterToShowName)
  {
    $this->updaterToShowName = $updaterToShowName;
  }
  
  public function getUpdaterToShowName()
  {
    return $this->updaterToShowName;
  }
  
  public function setUpdaterToShowUserId(UserId $updaterToShowUserId)
  {
    $this->updaterToShowUserId = $updaterToShowUserId;
  }
  
  public function getUpdaterToShowUserId()
  {
    return $this->updaterToShowUserId;
  }
}


class_alias(UserInfo::class, 'Google_Service_CloudSearch_UserInfo');
