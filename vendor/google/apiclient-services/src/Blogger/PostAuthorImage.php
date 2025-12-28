<?php


namespace Google\Service\Blogger;

class PostAuthorImage extends \Google\Model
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


class_alias(PostAuthorImage::class, 'Google_Service_Blogger_PostAuthorImage');
