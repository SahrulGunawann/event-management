<?php


namespace Google\Service\Classroom;

class GeminiGem extends \Google\Model
{
  
  public $id;
  
  public $title;
  
  public $url;

  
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
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(GeminiGem::class, 'Google_Service_Classroom_GeminiGem');
