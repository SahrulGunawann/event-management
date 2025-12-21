<?php


namespace Google\Service\Games;

class ProfileSettings extends \Google\Model
{
  
  public const FRIENDS_LIST_VISIBILITY_VISIBLE = 'VISIBLE';
  
  public const FRIENDS_LIST_VISIBILITY_REQUEST_REQUIRED = 'REQUEST_REQUIRED';
  
  public const FRIENDS_LIST_VISIBILITY_UNAVAILABLE = 'UNAVAILABLE';
  
  public $friendsListVisibility;
  
  public $kind;
  
  public $profileVisible;

  
  public function setFriendsListVisibility($friendsListVisibility)
  {
    $this->friendsListVisibility = $friendsListVisibility;
  }
  
  public function getFriendsListVisibility()
  {
    return $this->friendsListVisibility;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setProfileVisible($profileVisible)
  {
    $this->profileVisible = $profileVisible;
  }
  
  public function getProfileVisible()
  {
    return $this->profileVisible;
  }
}


class_alias(ProfileSettings::class, 'Google_Service_Games_ProfileSettings');
