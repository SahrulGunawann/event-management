<?php


namespace Google\Service\Compute;

class TCPHealthCheck extends \Google\Model
{
  
  public const PORT_SPECIFICATION_USE_FIXED_PORT = 'USE_FIXED_PORT';
  
  public const PORT_SPECIFICATION_USE_NAMED_PORT = 'USE_NAMED_PORT';
  
  public const PORT_SPECIFICATION_USE_SERVING_PORT = 'USE_SERVING_PORT';
  public const PROXY_HEADER_NONE = 'NONE';
  public const PROXY_HEADER_PROXY_V1 = 'PROXY_V1';
  
  public $port;
  
  public $portName;
  
  public $portSpecification;
  
  public $proxyHeader;
  
  public $request;
  
  public $response;

  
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
  
  public function setRequest($request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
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


class_alias(TCPHealthCheck::class, 'Google_Service_Compute_TCPHealthCheck');
