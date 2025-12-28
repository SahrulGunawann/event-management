<?php


namespace Google\Service\CloudRun;

class HTTPGetAction extends \Google\Collection
{
  protected $collection_key = 'httpHeaders';
  
  public $host;
  protected $httpHeadersType = HTTPHeader::class;
  protected $httpHeadersDataType = 'array';
  
  public $path;
  
  public $scheme;

  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setHttpHeaders($httpHeaders)
  {
    $this->httpHeaders = $httpHeaders;
  }
  
  public function getHttpHeaders()
  {
    return $this->httpHeaders;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setScheme($scheme)
  {
    $this->scheme = $scheme;
  }
  
  public function getScheme()
  {
    return $this->scheme;
  }
}


class_alias(HTTPGetAction::class, 'Google_Service_CloudRun_HTTPGetAction');
