<?php


namespace Google\Service\Sheets;

class Link extends \Google\Model
{
  
  public $uri;

  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(Link::class, 'Google_Service_Sheets_Link');
