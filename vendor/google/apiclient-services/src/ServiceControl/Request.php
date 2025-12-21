<?php


namespace Google\Service\ServiceControl;

class Request extends \Google\Model
{
  protected $authType = Auth::class;
  protected $authDataType = '';
  
  public $headers;
  
  public $host;
  
  public $id;
  
  public $method;
  
  public $origin;
  
  public $path;
  
  public $protocol;
  
  public $query;
  
  public $reason;
  
  public $scheme;
  
  public $size;
  
  public $time;

  
  public function setAuth(Auth $auth)
  {
    $this->auth = $auth;
  }
  
  public function getAuth()
  {
    return $this->auth;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setOrigin($origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setScheme($scheme)
  {
    $this->scheme = $scheme;
  }
  
  public function getScheme()
  {
    return $this->scheme;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setTime($time)
  {
    $this->time = $time;
  }
  
  public function getTime()
  {
    return $this->time;
  }
}


class_alias(Request::class, 'Google_Service_ServiceControl_Request');
