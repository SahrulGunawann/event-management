<?php


namespace Google\Service\TrafficDirectorService;

class PathSegment extends \Google\Model
{
  
  public $key;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
}


class_alias(PathSegment::class, 'Google_Service_TrafficDirectorService_PathSegment');
