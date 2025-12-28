<?php


namespace Google\Service\VMMigrationService;

class Link extends \Google\Model
{
  
  public $description;
  
  public $url;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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


class_alias(Link::class, 'Google_Service_VMMigrationService_Link');
