<?php


namespace Google\Service\Blogger;

class PostImages extends \Google\Model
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


class_alias(PostImages::class, 'Google_Service_Blogger_PostImages');
