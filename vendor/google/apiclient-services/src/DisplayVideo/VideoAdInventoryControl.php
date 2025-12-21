<?php


namespace Google\Service\DisplayVideo;

class VideoAdInventoryControl extends \Google\Model
{
  
  public $allowInFeed;
  
  public $allowInStream;
  
  public $allowShorts;

  
  public function setAllowInFeed($allowInFeed)
  {
    $this->allowInFeed = $allowInFeed;
  }
  
  public function getAllowInFeed()
  {
    return $this->allowInFeed;
  }
  
  public function setAllowInStream($allowInStream)
  {
    $this->allowInStream = $allowInStream;
  }
  
  public function getAllowInStream()
  {
    return $this->allowInStream;
  }
  
  public function setAllowShorts($allowShorts)
  {
    $this->allowShorts = $allowShorts;
  }
  
  public function getAllowShorts()
  {
    return $this->allowShorts;
  }
}


class_alias(VideoAdInventoryControl::class, 'Google_Service_DisplayVideo_VideoAdInventoryControl');
