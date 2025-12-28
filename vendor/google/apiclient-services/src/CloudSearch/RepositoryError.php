<?php


namespace Google\Service\CloudSearch;

class RepositoryError extends \Google\Model
{
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_NETWORK_ERROR = 'NETWORK_ERROR';
  
  public const TYPE_DNS_ERROR = 'DNS_ERROR';
  
  public const TYPE_CONNECTION_ERROR = 'CONNECTION_ERROR';
  
  public const TYPE_AUTHENTICATION_ERROR = 'AUTHENTICATION_ERROR';
  
  public const TYPE_AUTHORIZATION_ERROR = 'AUTHORIZATION_ERROR';
  
  public const TYPE_SERVER_ERROR = 'SERVER_ERROR';
  
  public const TYPE_QUOTA_EXCEEDED = 'QUOTA_EXCEEDED';
  
  public const TYPE_SERVICE_UNAVAILABLE = 'SERVICE_UNAVAILABLE';
  
  public const TYPE_CLIENT_ERROR = 'CLIENT_ERROR';
  
  public $errorMessage;
  
  public $httpStatusCode;
  
  public $type;

  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setHttpStatusCode($httpStatusCode)
  {
    $this->httpStatusCode = $httpStatusCode;
  }
  
  public function getHttpStatusCode()
  {
    return $this->httpStatusCode;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(RepositoryError::class, 'Google_Service_CloudSearch_RepositoryError');
