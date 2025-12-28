<?php


namespace Google\Service\YouTube;

class VideoLocalization extends \Google\Model
{
  
  public $description;
  
  public $title;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(VideoLocalization::class, 'Google_Service_YouTube_VideoLocalization');
