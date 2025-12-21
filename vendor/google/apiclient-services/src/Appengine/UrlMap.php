<?php


namespace Google\Service\Appengine;

class UrlMap extends \Google\Model
{
  
  public const AUTH_FAIL_ACTION_AUTH_FAIL_ACTION_UNSPECIFIED = 'AUTH_FAIL_ACTION_UNSPECIFIED';
  
  public const AUTH_FAIL_ACTION_AUTH_FAIL_ACTION_REDIRECT = 'AUTH_FAIL_ACTION_REDIRECT';
  
  public const AUTH_FAIL_ACTION_AUTH_FAIL_ACTION_UNAUTHORIZED = 'AUTH_FAIL_ACTION_UNAUTHORIZED';
  
  public const LOGIN_LOGIN_UNSPECIFIED = 'LOGIN_UNSPECIFIED';
  
  public const LOGIN_LOGIN_OPTIONAL = 'LOGIN_OPTIONAL';
  
  public const LOGIN_LOGIN_ADMIN = 'LOGIN_ADMIN';
  
  public const LOGIN_LOGIN_REQUIRED = 'LOGIN_REQUIRED';
  
  public const REDIRECT_HTTP_RESPONSE_CODE_REDIRECT_HTTP_RESPONSE_CODE_UNSPECIFIED = 'REDIRECT_HTTP_RESPONSE_CODE_UNSPECIFIED';
  
  public const REDIRECT_HTTP_RESPONSE_CODE_REDIRECT_HTTP_RESPONSE_CODE_301 = 'REDIRECT_HTTP_RESPONSE_CODE_301';
  
  public const REDIRECT_HTTP_RESPONSE_CODE_REDIRECT_HTTP_RESPONSE_CODE_302 = 'REDIRECT_HTTP_RESPONSE_CODE_302';
  
  public const REDIRECT_HTTP_RESPONSE_CODE_REDIRECT_HTTP_RESPONSE_CODE_303 = 'REDIRECT_HTTP_RESPONSE_CODE_303';
  
  public const REDIRECT_HTTP_RESPONSE_CODE_REDIRECT_HTTP_RESPONSE_CODE_307 = 'REDIRECT_HTTP_RESPONSE_CODE_307';
  
  public const SECURITY_LEVEL_SECURE_UNSPECIFIED = 'SECURE_UNSPECIFIED';
  
  public const SECURITY_LEVEL_SECURE_DEFAULT = 'SECURE_DEFAULT';
  
  public const SECURITY_LEVEL_SECURE_NEVER = 'SECURE_NEVER';
  
  public const SECURITY_LEVEL_SECURE_OPTIONAL = 'SECURE_OPTIONAL';
  
  public const SECURITY_LEVEL_SECURE_ALWAYS = 'SECURE_ALWAYS';
  protected $apiEndpointType = ApiEndpointHandler::class;
  protected $apiEndpointDataType = '';
  
  public $authFailAction;
  
  public $login;
  
  public $redirectHttpResponseCode;
  protected $scriptType = ScriptHandler::class;
  protected $scriptDataType = '';
  
  public $securityLevel;
  protected $staticFilesType = StaticFilesHandler::class;
  protected $staticFilesDataType = '';
  
  public $urlRegex;

  
  public function setApiEndpoint(ApiEndpointHandler $apiEndpoint)
  {
    $this->apiEndpoint = $apiEndpoint;
  }
  
  public function getApiEndpoint()
  {
    return $this->apiEndpoint;
  }
  
  public function setAuthFailAction($authFailAction)
  {
    $this->authFailAction = $authFailAction;
  }
  
  public function getAuthFailAction()
  {
    return $this->authFailAction;
  }
  
  public function setLogin($login)
  {
    $this->login = $login;
  }
  
  public function getLogin()
  {
    return $this->login;
  }
  
  public function setRedirectHttpResponseCode($redirectHttpResponseCode)
  {
    $this->redirectHttpResponseCode = $redirectHttpResponseCode;
  }
  
  public function getRedirectHttpResponseCode()
  {
    return $this->redirectHttpResponseCode;
  }
  
  public function setScript(ScriptHandler $script)
  {
    $this->script = $script;
  }
  
  public function getScript()
  {
    return $this->script;
  }
  
  public function setSecurityLevel($securityLevel)
  {
    $this->securityLevel = $securityLevel;
  }
  
  public function getSecurityLevel()
  {
    return $this->securityLevel;
  }
  
  public function setStaticFiles(StaticFilesHandler $staticFiles)
  {
    $this->staticFiles = $staticFiles;
  }
  
  public function getStaticFiles()
  {
    return $this->staticFiles;
  }
  
  public function setUrlRegex($urlRegex)
  {
    $this->urlRegex = $urlRegex;
  }
  
  public function getUrlRegex()
  {
    return $this->urlRegex;
  }
}


class_alias(UrlMap::class, 'Google_Service_Appengine_UrlMap');
