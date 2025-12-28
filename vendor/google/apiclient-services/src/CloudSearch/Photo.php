<?php


namespace Google\Service\CloudSearch;

class Photo extends \Google\Model
{
  
  public $url;

  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(Photo::class, 'Google_Service_CloudSearch_Photo');
