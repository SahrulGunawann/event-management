<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaOAuth2AuthorizationCode extends \Google\Model
{
  
  public const REQUEST_TYPE_REQUEST_TYPE_UNSPECIFIED = 'REQUEST_TYPE_UNSPECIFIED';
  
  public const REQUEST_TYPE_REQUEST_BODY = 'REQUEST_BODY';
  
  public const REQUEST_TYPE_QUERY_PARAMETERS = 'QUERY_PARAMETERS';
  
  public const REQUEST_TYPE_ENCODED_HEADER = 'ENCODED_HEADER';
  protected $accessTokenType = GoogleCloudIntegrationsV1alphaAccessToken::class;
  protected $accessTokenDataType = '';
  
  public $applyReauthPolicy;
  
  public $authCode;
  
  public $authEndpoint;
  protected $authParamsType = GoogleCloudIntegrationsV1alphaParameterMap::class;
  protected $authParamsDataType = '';
  
  public $clientId;
  
  public $clientSecret;
  
  public $requestType;
  
  public $scope;
  
  public $tokenEndpoint;
  protected $tokenParamsType = GoogleCloudIntegrationsV1alphaParameterMap::class;
  protected $tokenParamsDataType = '';

  
  public function setAccessToken(GoogleCloudIntegrationsV1alphaAccessToken $accessToken)
  {
    $this->accessToken = $accessToken;
  }
  
  public function getAccessToken()
  {
    return $this->accessToken;
  }
  
  public function setApplyReauthPolicy($applyReauthPolicy)
  {
    $this->applyReauthPolicy = $applyReauthPolicy;
  }
  
  public function getApplyReauthPolicy()
  {
    return $this->applyReauthPolicy;
  }
  
  public function setAuthCode($authCode)
  {
    $this->authCode = $authCode;
  }
  
  public function getAuthCode()
  {
    return $this->authCode;
  }
  
  public function setAuthEndpoint($authEndpoint)
  {
    $this->authEndpoint = $authEndpoint;
  }
  
  public function getAuthEndpoint()
  {
    return $this->authEndpoint;
  }
  
  public function setAuthParams(GoogleCloudIntegrationsV1alphaParameterMap $authParams)
  {
    $this->authParams = $authParams;
  }
  
  public function getAuthParams()
  {
    return $this->authParams;
  }
  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setClientSecret($clientSecret)
  {
    $this->clientSecret = $clientSecret;
  }
  
  public function getClientSecret()
  {
    return $this->clientSecret;
  }
  
  public function setRequestType($requestType)
  {
    $this->requestType = $requestType;
  }
  
  public function getRequestType()
  {
    return $this->requestType;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setTokenEndpoint($tokenEndpoint)
  {
    $this->tokenEndpoint = $tokenEndpoint;
  }
  
  public function getTokenEndpoint()
  {
    return $this->tokenEndpoint;
  }
  
  public function setTokenParams(GoogleCloudIntegrationsV1alphaParameterMap $tokenParams)
  {
    $this->tokenParams = $tokenParams;
  }
  
  public function getTokenParams()
  {
    return $this->tokenParams;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaOAuth2AuthorizationCode::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaOAuth2AuthorizationCode');
