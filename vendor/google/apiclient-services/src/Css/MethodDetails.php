<?php


namespace Google\Service\Css;

class MethodDetails extends \Google\Model
{
  
  public $method;
  
  public $path;
  
  public $subapi;
  
  public $version;

  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setSubapi($subapi)
  {
    $this->subapi = $subapi;
  }
  
  public function getSubapi()
  {
    return $this->subapi;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(MethodDetails::class, 'Google_Service_Css_MethodDetails');
