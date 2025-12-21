<?php


namespace Google\Service\Monitoring;

class Link extends \Google\Model
{
  
  public $displayName;
  
  public $url;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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


class_alias(Link::class, 'Google_Service_Monitoring_Link');
