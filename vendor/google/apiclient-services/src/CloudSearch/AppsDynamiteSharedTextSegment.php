<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedTextSegment extends \Google\Model
{
  
  public $length;
  
  public $startIndex;

  
  public function setLength($length)
  {
    $this->length = $length;
  }
  
  public function getLength()
  {
    return $this->length;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
}


class_alias(AppsDynamiteSharedTextSegment::class, 'Google_Service_CloudSearch_AppsDynamiteSharedTextSegment');
