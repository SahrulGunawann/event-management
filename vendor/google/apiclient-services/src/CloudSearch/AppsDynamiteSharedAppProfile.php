<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedAppProfile extends \Google\Model
{
  
  public $avatarEmoji;
  
  public $avatarUrl;
  
  public $name;

  
  public function setAvatarEmoji($avatarEmoji)
  {
    $this->avatarEmoji = $avatarEmoji;
  }
  
  public function getAvatarEmoji()
  {
    return $this->avatarEmoji;
  }
  
  public function setAvatarUrl($avatarUrl)
  {
    $this->avatarUrl = $avatarUrl;
  }
  
  public function getAvatarUrl()
  {
    return $this->avatarUrl;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(AppsDynamiteSharedAppProfile::class, 'Google_Service_CloudSearch_AppsDynamiteSharedAppProfile');
