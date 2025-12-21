<?php


namespace Google\Service\CloudSearch;

class UserDisplayInfo extends \Google\Model
{
  
  public $avatarUrl;
  
  public $displayName;

  
  public function setAvatarUrl($avatarUrl)
  {
    $this->avatarUrl = $avatarUrl;
  }
  
  public function getAvatarUrl()
  {
    return $this->avatarUrl;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(UserDisplayInfo::class, 'Google_Service_CloudSearch_UserDisplayInfo');
