<?php


namespace Google\Service\Blogger;

class PageAuthorImage extends \Google\Model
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


class_alias(PageAuthorImage::class, 'Google_Service_Blogger_PageAuthorImage');
