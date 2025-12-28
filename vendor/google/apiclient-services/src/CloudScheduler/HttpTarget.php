<?php


namespace Google\Service\CloudScheduler;

class HttpTarget extends \Google\Model
{
  
  public const HTTP_METHOD_HTTP_METHOD_UNSPECIFIED = 'HTTP_METHOD_UNSPECIFIED';
  
  public const HTTP_METHOD_POST = 'POST';
  
  public const HTTP_METHOD_GET = 'GET';
  
  public const HTTP_METHOD_HEAD = 'HEAD';
  
  public const HTTP_METHOD_PUT = 'PUT';
  
  public const HTTP_METHOD_DELETE = 'DELETE';
  
  public const HTTP_METHOD_PATCH = 'PATCH';
  
  public const HTTP_METHOD_OPTIONS = 'OPTIONS';
  
  public $body;
  
  public $headers;
  
  public $httpMethod;
  protected $oauthTokenType = OAuthToken::class;
  protected $oauthTokenDataType = '';
  protected $oidcTokenType = OidcToken::class;
  protected $oidcTokenDataType = '';
  
  public $uri;

  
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
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(HttpTarget::class, 'Google_Service_CloudScheduler_HttpTarget');
