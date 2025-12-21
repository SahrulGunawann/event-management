<?php


namespace Google\Service\Storagetransfer;

class S3CompatibleMetadata extends \Google\Model
{
  
  public const AUTH_METHOD_AUTH_METHOD_UNSPECIFIED = 'AUTH_METHOD_UNSPECIFIED';
  
  public const AUTH_METHOD_AUTH_METHOD_AWS_SIGNATURE_V4 = 'AUTH_METHOD_AWS_SIGNATURE_V4';
  
  public const AUTH_METHOD_AUTH_METHOD_AWS_SIGNATURE_V2 = 'AUTH_METHOD_AWS_SIGNATURE_V2';
  
  public const LIST_API_LIST_API_UNSPECIFIED = 'LIST_API_UNSPECIFIED';
  
  public const LIST_API_LIST_OBJECTS_V2 = 'LIST_OBJECTS_V2';
  
  public const LIST_API_LIST_OBJECTS = 'LIST_OBJECTS';
  
  public const PROTOCOL_NETWORK_PROTOCOL_UNSPECIFIED = 'NETWORK_PROTOCOL_UNSPECIFIED';
  
  public const PROTOCOL_NETWORK_PROTOCOL_HTTPS = 'NETWORK_PROTOCOL_HTTPS';
  
  public const PROTOCOL_NETWORK_PROTOCOL_HTTP = 'NETWORK_PROTOCOL_HTTP';
  
  public const REQUEST_MODEL_REQUEST_MODEL_UNSPECIFIED = 'REQUEST_MODEL_UNSPECIFIED';
  
  public const REQUEST_MODEL_REQUEST_MODEL_VIRTUAL_HOSTED_STYLE = 'REQUEST_MODEL_VIRTUAL_HOSTED_STYLE';
  
  public const REQUEST_MODEL_REQUEST_MODEL_PATH_STYLE = 'REQUEST_MODEL_PATH_STYLE';
  
  public $authMethod;
  
  public $listApi;
  
  public $protocol;
  
  public $requestModel;

  
  public function setAuthMethod($authMethod)
  {
    $this->authMethod = $authMethod;
  }
  
  public function getAuthMethod()
  {
    return $this->authMethod;
  }
  
  public function setListApi($listApi)
  {
    $this->listApi = $listApi;
  }
  
  public function getListApi()
  {
    return $this->listApi;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setRequestModel($requestModel)
  {
    $this->requestModel = $requestModel;
  }
  
  public function getRequestModel()
  {
    return $this->requestModel;
  }
}


class_alias(S3CompatibleMetadata::class, 'Google_Service_Storagetransfer_S3CompatibleMetadata');
