<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Reference extends \Google\Model
{
  
  public $source;
  
  public $uri;

  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudSecuritycenterV2Reference::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Reference');
