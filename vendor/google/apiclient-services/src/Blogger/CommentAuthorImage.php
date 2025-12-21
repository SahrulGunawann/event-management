<?php


namespace Google\Service\Blogger;

class CommentAuthorImage extends \Google\Model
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


class_alias(CommentAuthorImage::class, 'Google_Service_Blogger_CommentAuthorImage');
