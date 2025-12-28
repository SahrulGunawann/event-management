<?php


namespace Google\Service\CloudScheduler;

class AppEngineHttpTarget extends \Google\Model
{
  
  public const HTTP_METHOD_HTTP_METHOD_UNSPECIFIED = 'HTTP_METHOD_UNSPECIFIED';
  
  public const HTTP_METHOD_POST = 'POST';
  
  public const HTTP_METHOD_GET = 'GET';
  
  public const HTTP_METHOD_HEAD = 'HEAD';
  
  public const HTTP_METHOD_PUT = 'PUT';
  
  public const HTTP_METHOD_DELETE = 'DELETE';
  
  public const HTTP_METHOD_PATCH = 'PATCH';
  
  public const HTTP_METHOD_OPTIONS = 'OPTIONS';
  protected $appEngineRoutingType = AppEngineRouting::class;
  protected $appEngineRoutingDataType = '';
  
  public $body;
  
  public $headers;
  
  public $httpMethod;
  
  public $relativeUri;

  
  public function setAppEngineRouting(AppEngineRouting $appEngineRouting)
  {
    $this->appEngineRouting = $appEngineRouting;
  }
  
  public function getAppEngineRouting()
  {
    return $this->appEngineRouting;
  }
  
  public function setBody($body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setHttpMethod($httpMethod)
  {
    $this->httpMethod = $httpMethod;
  }
  
  public function getHttpMethod()
  {
    return $this->httpMethod;
  }
  
  public function setRelativeUri($relativeUri)
  {
    $this->relativeUri = $relativeUri;
  }
  
  public function getRelativeUri()
  {
    return $this->relativeUri;
  }
}


class_alias(AppEngineHttpTarget::class, 'Google_Service_CloudScheduler_AppEngineHttpTarget');
