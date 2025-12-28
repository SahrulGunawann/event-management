<?php


namespace Google\Service\Appengine;

class ApiConfigHandler extends \Google\Model
{
  
  public const AUTH_FAIL_ACTION_AUTH_FAIL_ACTION_UNSPECIFIED = 'AUTH_FAIL_ACTION_UNSPECIFIED';
  
  public const AUTH_FAIL_ACTION_AUTH_FAIL_ACTION_REDIRECT = 'AUTH_FAIL_ACTION_REDIRECT';
  
  public const AUTH_FAIL_ACTION_AUTH_FAIL_ACTION_UNAUTHORIZED = 'AUTH_FAIL_ACTION_UNAUTHORIZED';
  
  public const LOGIN_LOGIN_UNSPECIFIED = 'LOGIN_UNSPECIFIED';
  
  public const LOGIN_LOGIN_OPTIONAL = 'LOGIN_OPTIONAL';
  
  public const LOGIN_LOGIN_ADMIN = 'LOGIN_ADMIN';
  
  public const LOGIN_LOGIN_REQUIRED = 'LOGIN_REQUIRED';
  
  public const SECURITY_LEVEL_SECURE_UNSPECIFIED = 'SECURE_UNSPECIFIED';
  
  public const SECURITY_LEVEL_SECURE_DEFAULT = 'SECURE_DEFAULT';
  
  public const SECURITY_LEVEL_SECURE_NEVER = 'SECURE_NEVER';
  
  public const SECURITY_LEVEL_SECURE_OPTIONAL = 'SECURE_OPTIONAL';
  
  public const SECURITY_LEVEL_SECURE_ALWAYS = 'SECURE_ALWAYS';
  
  public $authFailAction;
  
  public $login;
  
  public $script;
  
  public $securityLevel;
  
  public $url;

  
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
  
  public function setScript($script)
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
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(ApiConfigHandler::class, 'Google_Service_Appengine_ApiConfigHandler');
