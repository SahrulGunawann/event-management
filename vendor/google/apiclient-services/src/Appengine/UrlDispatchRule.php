<?php


namespace Google\Service\Appengine;

class UrlDispatchRule extends \Google\Model
{
  
  public $domain;
  
  public $path;
  
  public $service;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(UrlDispatchRule::class, 'Google_Service_Appengine_UrlDispatchRule');
