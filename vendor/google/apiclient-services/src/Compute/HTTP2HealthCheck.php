<?php


namespace Google\Service\Compute;

class HTTP2HealthCheck extends \Google\Model
{
  
  public const PORT_SPECIFICATION_USE_FIXED_PORT = 'USE_FIXED_PORT';
  
  public const PORT_SPECIFICATION_USE_NAMED_PORT = 'USE_NAMED_PORT';
  
  public const PORT_SPECIFICATION_USE_SERVING_PORT = 'USE_SERVING_PORT';
  public const PROXY_HEADER_NONE = 'NONE';
  public const PROXY_HEADER_PROXY_V1 = 'PROXY_V1';
  
  public $host;
  
  public $port;
  
  public $portName;
  
  public $portSpecification;
  
  public $proxyHeader;
  
  public $requestPath;
  
  public $response;

  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setPortName($portName)
  {
    $this->portName = $portName;
  }
  
  public function getPortName()
  {
    return $this->portName;
  }
  
  public function setPortSpecification($portSpecification)
  {
    $this->portSpecification = $portSpecification;
  }
  
  public function getPortSpecification()
  {
    return $this->portSpecification;
  }
  
  public function setProxyHeader($proxyHeader)
  {
    $this->proxyHeader = $proxyHeader;
  }
  
  public function getProxyHeader()
  {
    return $this->proxyHeader;
  }
  
  public function setRequestPath($requestPath)
  {
    $this->requestPath = $requestPath;
  }
  
  public function getRequestPath()
  {
    return $this->requestPath;
  }
  
  public function setResponse($response)
  {
    $this->response = $response;
  }
  
  public function getResponse()
  {
    return $this->response;
  }
}


class_alias(HTTP2HealthCheck::class, 'Google_Service_Compute_HTTP2HealthCheck');
