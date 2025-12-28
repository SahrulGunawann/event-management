<?php


namespace Google\Service\DisplayVideo;

class Asset extends \Google\Model
{
  
  public $content;
  
  public $mediaId;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setMediaId($mediaId)
  {
    $this->mediaId = $mediaId;
  }
  
  public function getMediaId()
  {
    return $this->mediaId;
  }
}


class_alias(Asset::class, 'Google_Service_DisplayVideo_Asset');
