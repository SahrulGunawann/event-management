<?php


namespace Google\Service\GamesManagement;

class ProfileSettings extends \Google\Model
{
  
  public $kind;
  
  public $profileVisible;

  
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


class_alias(ProfileSettings::class, 'Google_Service_GamesManagement_ProfileSettings');
