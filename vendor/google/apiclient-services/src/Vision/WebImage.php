<?php


namespace Google\Service\Vision;

class WebImage extends \Google\Model
{
  
  public $score;
  
  public $url;

  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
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


class_alias(WebImage::class, 'Google_Service_Vision_WebImage');
