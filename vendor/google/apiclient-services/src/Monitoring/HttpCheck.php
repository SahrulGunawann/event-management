<?php


namespace Google\Service\Monitoring;

class HttpCheck extends \Google\Collection
{
  
  public const CONTENT_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const CONTENT_TYPE_URL_ENCODED = 'URL_ENCODED';
  
  public const CONTENT_TYPE_USER_PROVIDED = 'USER_PROVIDED';
  
  public const REQUEST_METHOD_METHOD_UNSPECIFIED = 'METHOD_UNSPECIFIED';
  
  public const REQUEST_METHOD_GET = 'GET';
  
  public const REQUEST_METHOD_POST = 'POST';
  protected $collection_key = 'acceptedResponseStatusCodes';
  protected $acceptedResponseStatusCodesType = ResponseStatusCode::class;
  protected $acceptedResponseStatusCodesDataType = 'array';
  protected $authInfoType = BasicAuthentication::class;
  protected $authInfoDataType = '';
  
  public $body;
  
  public $contentType;
  
  public $customContentType;
  
  public $headers;
  
  public $maskHeaders;
  
  public $path;
  protected $pingConfigType = PingConfig::class;
  protected $pingConfigDataType = '';
  
  public $port;
  
  public $requestMethod;
  protected $serviceAgentAuthenticationType = ServiceAgentAuthentication::class;
  protected $serviceAgentAuthenticationDataType = '';
  
  public $useSsl;
  
  public $validateSsl;

  
  public function setAcceptedResponseStatusCodes($acceptedResponseStatusCodes)
  {
    $this->acceptedResponseStatusCodes = $acceptedResponseStatusCodes;
  }
  
  public function getAcceptedResponseStatusCodes()
  {
    return $this->acceptedResponseStatusCodes;
  }
  
  public function setAuthInfo(BasicAuthentication $authInfo)
  {
    $this->authInfo = $authInfo;
  }
  
  public function getAuthInfo()
  {
    return $this->authInfo;
  }
  
  public function setBody($body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setCustomContentType($customContentType)
  {
    $this->customContentType = $customContentType;
  }
  
  public function getCustomContentType()
  {
    return $this->customContentType;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setMaskHeaders($maskHeaders)
  {
    $this->maskHeaders = $maskHeaders;
  }
  
  public function getMaskHeaders()
  {
    return $this->maskHeaders;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setPingConfig(PingConfig $pingConfig)
  {
    $this->pingConfig = $pingConfig;
  }
  
  public function getPingConfig()
  {
    return $this->pingConfig;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setRequestMethod($requestMethod)
  {
    $this->requestMethod = $requestMethod;
  }
  
  public function getRequestMethod()
  {
    return $this->requestMethod;
  }
  
  public function setServiceAgentAuthentication(ServiceAgentAuthentication $serviceAgentAuthentication)
  {
    $this->serviceAgentAuthentication = $serviceAgentAuthentication;
  }
  
  public function getServiceAgentAuthentication()
  {
    return $this->serviceAgentAuthentication;
  }
  
  public function setUseSsl($useSsl)
  {
    $this->useSsl = $useSsl;
  }
  
  public function getUseSsl()
  {
    return $this->useSsl;
  }
  
  public function setValidateSsl($validateSsl)
  {
    $this->validateSsl = $validateSsl;
  }
  
  public function getValidateSsl()
  {
    return $this->validateSsl;
  }
}


class_alias(HttpCheck::class, 'Google_Service_Monitoring_HttpCheck');
