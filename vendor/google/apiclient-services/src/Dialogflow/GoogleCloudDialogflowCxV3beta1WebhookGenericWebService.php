<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1WebhookGenericWebService extends \Google\Collection
{
  
  public const HTTP_METHOD_HTTP_METHOD_UNSPECIFIED = 'HTTP_METHOD_UNSPECIFIED';
  
  public const HTTP_METHOD_POST = 'POST';
  
  public const HTTP_METHOD_GET = 'GET';
  
  public const HTTP_METHOD_HEAD = 'HEAD';
  
  public const HTTP_METHOD_PUT = 'PUT';
  
  public const HTTP_METHOD_DELETE = 'DELETE';
  
  public const HTTP_METHOD_PATCH = 'PATCH';
  
  public const HTTP_METHOD_OPTIONS = 'OPTIONS';
  
  public const SERVICE_AGENT_AUTH_SERVICE_AGENT_AUTH_UNSPECIFIED = 'SERVICE_AGENT_AUTH_UNSPECIFIED';
  
  public const SERVICE_AGENT_AUTH_NONE = 'NONE';
  
  public const SERVICE_AGENT_AUTH_ID_TOKEN = 'ID_TOKEN';
  
  public const SERVICE_AGENT_AUTH_ACCESS_TOKEN = 'ACCESS_TOKEN';
  
  public const WEBHOOK_TYPE_WEBHOOK_TYPE_UNSPECIFIED = 'WEBHOOK_TYPE_UNSPECIFIED';
  
  public const WEBHOOK_TYPE_STANDARD = 'STANDARD';
  
  public const WEBHOOK_TYPE_FLEXIBLE = 'FLEXIBLE';
  protected $collection_key = 'allowedCaCerts';
  
  public $allowedCaCerts;
  
  public $httpMethod;
  protected $oauthConfigType = GoogleCloudDialogflowCxV3beta1WebhookGenericWebServiceOAuthConfig::class;
  protected $oauthConfigDataType = '';
  
  public $parameterMapping;
  
  public $password;
  
  public $requestBody;
  
  public $requestHeaders;
  
  public $secretVersionForUsernamePassword;
  protected $secretVersionsForRequestHeadersType = GoogleCloudDialogflowCxV3beta1WebhookGenericWebServiceSecretVersionHeaderValue::class;
  protected $secretVersionsForRequestHeadersDataType = 'map';
  protected $serviceAccountAuthConfigType = GoogleCloudDialogflowCxV3beta1WebhookGenericWebServiceServiceAccountAuthConfig::class;
  protected $serviceAccountAuthConfigDataType = '';
  
  public $serviceAgentAuth;
  
  public $uri;
  
  public $username;
  
  public $webhookType;

  
  public function setAllowedCaCerts($allowedCaCerts)
  {
    $this->allowedCaCerts = $allowedCaCerts;
  }
  
  public function getAllowedCaCerts()
  {
    return $this->allowedCaCerts;
  }
  
  public function setHttpMethod($httpMethod)
  {
    $this->httpMethod = $httpMethod;
  }
  
  public function getHttpMethod()
  {
    return $this->httpMethod;
  }
  
  public function setOauthConfig(GoogleCloudDialogflowCxV3beta1WebhookGenericWebServiceOAuthConfig $oauthConfig)
  {
    $this->oauthConfig = $oauthConfig;
  }
  
  public function getOauthConfig()
  {
    return $this->oauthConfig;
  }
  
  public function setParameterMapping($parameterMapping)
  {
    $this->parameterMapping = $parameterMapping;
  }
  
  public function getParameterMapping()
  {
    return $this->parameterMapping;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setRequestBody($requestBody)
  {
    $this->requestBody = $requestBody;
  }
  
  public function getRequestBody()
  {
    return $this->requestBody;
  }
  
  public function setRequestHeaders($requestHeaders)
  {
    $this->requestHeaders = $requestHeaders;
  }
  
  public function getRequestHeaders()
  {
    return $this->requestHeaders;
  }
  
  public function setSecretVersionForUsernamePassword($secretVersionForUsernamePassword)
  {
    $this->secretVersionForUsernamePassword = $secretVersionForUsernamePassword;
  }
  
  public function getSecretVersionForUsernamePassword()
  {
    return $this->secretVersionForUsernamePassword;
  }
  
  public function setSecretVersionsForRequestHeaders($secretVersionsForRequestHeaders)
  {
    $this->secretVersionsForRequestHeaders = $secretVersionsForRequestHeaders;
  }
  
  public function getSecretVersionsForRequestHeaders()
  {
    return $this->secretVersionsForRequestHeaders;
  }
  
  public function setServiceAccountAuthConfig(GoogleCloudDialogflowCxV3beta1WebhookGenericWebServiceServiceAccountAuthConfig $serviceAccountAuthConfig)
  {
    $this->serviceAccountAuthConfig = $serviceAccountAuthConfig;
  }
  
  public function getServiceAccountAuthConfig()
  {
    return $this->serviceAccountAuthConfig;
  }
  
  public function setServiceAgentAuth($serviceAgentAuth)
  {
    $this->serviceAgentAuth = $serviceAgentAuth;
  }
  
  public function getServiceAgentAuth()
  {
    return $this->serviceAgentAuth;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
  
  public function setWebhookType($webhookType)
  {
    $this->webhookType = $webhookType;
  }
  
  public function getWebhookType()
  {
    return $this->webhookType;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1WebhookGenericWebService::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1WebhookGenericWebService');
