<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteYoutubeMetadata extends \Google\Model
{
  
  public $id;
  
  public $shouldNotRender;
  
  public $startTime;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setShouldNotRender($shouldNotRender)
  {
    $this->shouldNotRender = $shouldNotRender;
  }
  
  public function getShouldNotRender()
  {
    return $this->shouldNotRender;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(AppsDynamiteYoutubeMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteYoutubeMetadata');
