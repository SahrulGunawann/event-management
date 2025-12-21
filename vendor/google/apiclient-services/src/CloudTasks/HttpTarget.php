<?php


namespace Google\Service\CloudTasks;

class HttpTarget extends \Google\Collection
{
  
  public const HTTP_METHOD_HTTP_METHOD_UNSPECIFIED = 'HTTP_METHOD_UNSPECIFIED';
  
  public const HTTP_METHOD_POST = 'POST';
  
  public const HTTP_METHOD_GET = 'GET';
  
  public const HTTP_METHOD_HEAD = 'HEAD';
  
  public const HTTP_METHOD_PUT = 'PUT';
  
  public const HTTP_METHOD_DELETE = 'DELETE';
  
  public const HTTP_METHOD_PATCH = 'PATCH';
  
  public const HTTP_METHOD_OPTIONS = 'OPTIONS';
  protected $collection_key = 'headerOverrides';
  protected $headerOverridesType = HeaderOverride::class;
  protected $headerOverridesDataType = 'array';
  
  public $httpMethod;
  protected $oauthTokenType = OAuthToken::class;
  protected $oauthTokenDataType = '';
  protected $oidcTokenType = OidcToken::class;
  protected $oidcTokenDataType = '';
  protected $uriOverrideType = UriOverride::class;
  protected $uriOverrideDataType = '';

  
  public function setHeaderOverrides($headerOverrides)
  {
    $this->headerOverrides = $headerOverrides;
  }
  
  public function getHeaderOverrides()
  {
    return $this->headerOverrides;
  }
  
  public function setHttpMethod($httpMethod)
  {
    $this->httpMethod = $httpMethod;
  }
  
  public function getHttpMethod()
  {
    return $this->httpMethod;
  }
  
  public function setOauthToken(OAuthToken $oauthToken)
  {
    $this->oauthToken = $oauthToken;
  }
  
  public function getOauthToken()
  {
    return $this->oauthToken;
  }
  
  public function setOidcToken(OidcToken $oidcToken)
  {
    $this->oidcToken = $oidcToken;
  }
  
  public function getOidcToken()
  {
    return $this->oidcToken;
  }
  
  public function setUriOverride(UriOverride $uriOverride)
  {
    $this->uriOverride = $uriOverride;
  }
  
  public function getUriOverride()
  {
    return $this->uriOverride;
  }
}


class_alias(HttpTarget::class, 'Google_Service_CloudTasks_HttpTarget');
