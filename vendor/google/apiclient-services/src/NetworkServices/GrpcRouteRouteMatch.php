<?php


namespace Google\Service\NetworkServices;

class GrpcRouteRouteMatch extends \Google\Collection
{
  protected $collection_key = 'headers';
  protected $headersType = GrpcRouteHeaderMatch::class;
  protected $headersDataType = 'array';
  protected $methodType = GrpcRouteMethodMatch::class;
  protected $methodDataType = '';

  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setMethod(GrpcRouteMethodMatch $method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
}


class_alias(GrpcRouteRouteMatch::class, 'Google_Service_NetworkServices_GrpcRouteRouteMatch');
