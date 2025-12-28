<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1HttpOperationDetails extends \Google\Collection
{
  protected $collection_key = 'pathParams';
  protected $httpOperationType = GoogleCloudApihubV1HttpOperation::class;
  protected $httpOperationDataType = '';
  protected $pathParamsType = GoogleCloudApihubV1PathParam::class;
  protected $pathParamsDataType = 'array';
  protected $queryParamsType = GoogleCloudApihubV1QueryParam::class;
  protected $queryParamsDataType = 'map';
  protected $requestType = GoogleCloudApihubV1HttpRequest::class;
  protected $requestDataType = '';
  protected $responseType = GoogleCloudApihubV1HttpResponse::class;
  protected $responseDataType = '';

  
  public function setHttpOperation(GoogleCloudApihubV1HttpOperation $httpOperation)
  {
    $this->httpOperation = $httpOperation;
  }
  
  public function getHttpOperation()
  {
    return $this->httpOperation;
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
  
  public function setRequest(GoogleCloudApihubV1HttpRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
  
  public function setResponse(GoogleCloudApihubV1HttpResponse $response)
  {
    $this->response = $response;
  }
  
  public function getResponse()
  {
    return $this->response;
  }
}


class_alias(GoogleCloudApihubV1HttpOperationDetails::class, 'Google_Service_APIhub_GoogleCloudApihubV1HttpOperationDetails');
