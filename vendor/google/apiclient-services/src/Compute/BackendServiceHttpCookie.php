<?php


namespace Google\Service\Compute;

class BackendServiceHttpCookie extends \Google\Model
{
  
  public $name;
  
  public $path;
  protected $ttlType = Duration::class;
  protected $ttlDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setTtl(Duration $ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
}


class_alias(BackendServiceHttpCookie::class, 'Google_Service_Compute_BackendServiceHttpCookie');
