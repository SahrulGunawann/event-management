<?php


namespace Google\Service\WorkspaceEvents;

class AuthorizationCodeOAuthFlow extends \Google\Model
{
  
  public $authorizationUrl;
  
  public $refreshUrl;
  
  public $scopes;
  
  public $tokenUrl;

  
  public function setAuthorizationUrl($authorizationUrl)
  {
    $this->authorizationUrl = $authorizationUrl;
  }
  
  public function getAuthorizationUrl()
  {
    return $this->authorizationUrl;
  }
  
  public function setRefreshUrl($refreshUrl)
  {
    $this->refreshUrl = $refreshUrl;
  }
  
  public function getRefreshUrl()
  {
    return $this->refreshUrl;
  }
  
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  
  public function getScopes()
  {
    return $this->scopes;
  }
  
  public function setTokenUrl($tokenUrl)
  {
    $this->tokenUrl = $tokenUrl;
  }
  
  public function getTokenUrl()
  {
    return $this->tokenUrl;
  }
}


class_alias(AuthorizationCodeOAuthFlow::class, 'Google_Service_WorkspaceEvents_AuthorizationCodeOAuthFlow');
