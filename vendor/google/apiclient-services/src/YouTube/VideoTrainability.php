<?php


namespace Google\Service\YouTube;

class VideoTrainability extends \Google\Collection
{
  protected $collection_key = 'permitted';
  
  public $etag;
  
  public $kind;
  
  public $permitted;
  
  public $videoId;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPermitted($permitted)
  {
    $this->permitted = $permitted;
  }
  
  public function getPermitted()
  {
    return $this->permitted;
  }
  
  public function setVideoId($videoId)
  {
    $this->videoId = $videoId;
  }
  
  public function getVideoId()
  {
    return $this->videoId;
  }
}


class_alias(VideoTrainability::class, 'Google_Service_YouTube_VideoTrainability');
