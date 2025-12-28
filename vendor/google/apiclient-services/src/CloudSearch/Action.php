<?php


namespace Google\Service\CloudSearch;

class Action extends \Google\Model
{
  
  public $title;
  
  public $url;

  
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


class_alias(Action::class, 'Google_Service_CloudSearch_Action');
