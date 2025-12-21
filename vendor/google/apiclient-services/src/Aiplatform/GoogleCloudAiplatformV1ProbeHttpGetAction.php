<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ProbeHttpGetAction extends \Google\Collection
{
  protected $collection_key = 'httpHeaders';
  
  public $host;
  protected $httpHeadersType = GoogleCloudAiplatformV1ProbeHttpHeader::class;
  protected $httpHeadersDataType = 'array';
  
  public $path;
  
  public $port;
  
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
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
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


class_alias(GoogleCloudAiplatformV1ProbeHttpGetAction::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ProbeHttpGetAction');
