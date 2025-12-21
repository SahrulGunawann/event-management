<?php


namespace Google\Service\TagManager;

class ZoneChildContainer extends \Google\Model
{
  
  public $nickname;
  
  public $publicId;

  
  public function setNickname($nickname)
  {
    $this->nickname = $nickname;
  }
  
  public function getNickname()
  {
    return $this->nickname;
  }
  
  public function setPublicId($publicId)
  {
    $this->publicId = $publicId;
  }
  
  public function getPublicId()
  {
    return $this->publicId;
  }
}


class_alias(ZoneChildContainer::class, 'Google_Service_TagManager_ZoneChildContainer');
