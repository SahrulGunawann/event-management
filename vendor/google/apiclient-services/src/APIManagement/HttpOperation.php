<?php


namespace Google\Service\APIManagement;

class HttpOperation extends \Google\Collection
{
  
  public const METHOD_HTTP_METHOD_UNSPECIFIED = 'HTTP_METHOD_UNSPECIFIED';
  
  public const METHOD_GET = 'GET';
  
  public const METHOD_HEAD = 'HEAD';
  
  public const METHOD_POST = 'POST';
  
  public const METHOD_PUT = 'PUT';
  
  public const METHOD_PATCH = 'PATCH';
  
  public const METHOD_DELETE = 'DELETE';
  
  public const METHOD_TRACE = 'TRACE';
  
  public const METHOD_OPTIONS = 'OPTIONS';
  
  public const METHOD_CONNECT = 'CONNECT';
  protected $collection_key = 'pathParams';
  
  public $method;
  
  public $path;
  protected $pathParamsType = HttpOperationPathParam::class;
  protected $pathParamsDataType = 'array';
  protected $queryParamsType = HttpOperationQueryParam::class;
  protected $queryParamsDataType = 'map';
  protected $requestType = HttpOperationHttpRequest::class;
  protected $requestDataType = '';
  protected $responseType = HttpOperationHttpResponse::class;
  protected $responseDataType = '';

  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setPathParams($pathParams)
  {
    $this->pathParams = $pathParams;
  }
  
  public function getPathParams()
  {
    return $this->pathParams;
  }
  
  public function setQueryParams($queryParams)
  {
    $this->queryParams = $queryParams;
  }
  
  public function getQueryParams()
  {
    return $this->queryParams;
  }
  
  public function setRequest(HttpOperationHttpRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
  
  public function setResponse(HttpOperationHttpResponse $response)
  {
    $this->response = $response;
  }
  
  public function getResponse()
  {
    return $this->response;
  }
}


class_alias(HttpOperation::class, 'Google_Service_APIManagement_HttpOperation');
