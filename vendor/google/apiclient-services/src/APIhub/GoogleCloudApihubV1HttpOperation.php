<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1HttpOperation extends \Google\Model
{
  
  public const METHOD_METHOD_UNSPECIFIED = 'METHOD_UNSPECIFIED';
  
  public const METHOD_GET = 'GET';
  
  public const METHOD_PUT = 'PUT';
  
  public const METHOD_POST = 'POST';
  
  public const METHOD_DELETE = 'DELETE';
  
  public const METHOD_OPTIONS = 'OPTIONS';
  
  public const METHOD_HEAD = 'HEAD';
  
  public const METHOD_PATCH = 'PATCH';
  
  public const METHOD_TRACE = 'TRACE';
  
  public $method;
  protected $pathType = GoogleCloudApihubV1Path::class;
  protected $pathDataType = '';

  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setPath(GoogleCloudApihubV1Path $path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(GoogleCloudApihubV1HttpOperation::class, 'Google_Service_APIhub_GoogleCloudApihubV1HttpOperation');
