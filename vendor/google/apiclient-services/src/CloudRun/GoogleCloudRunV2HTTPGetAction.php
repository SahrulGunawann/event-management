<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2HTTPGetAction extends \Google\Collection
{
  protected $collection_key = 'httpHeaders';
  protected $httpHeadersType = GoogleCloudRunV2HTTPHeader::class;
  protected $httpHeadersDataType = 'array';
  
  public $path;
  
  public $port;

  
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
}


class_alias(GoogleCloudRunV2HTTPGetAction::class, 'Google_Service_CloudRun_GoogleCloudRunV2HTTPGetAction');
