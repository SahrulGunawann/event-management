<?php


namespace Google\Service\CloudSearch;

class WhiteboardInfo extends \Google\Model
{
  
  public $id;
  
  public $title;
  
  public $uri;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(WhiteboardInfo::class, 'Google_Service_CloudSearch_WhiteboardInfo');
