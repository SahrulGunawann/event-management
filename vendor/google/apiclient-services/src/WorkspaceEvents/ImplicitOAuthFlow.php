<?php


namespace Google\Service\WorkspaceEvents;

class ImplicitOAuthFlow extends \Google\Model
{
  
  public $authorizationUrl;
  
  public $refreshUrl;
  
  public $scopes;

  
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
}


class_alias(ImplicitOAuthFlow::class, 'Google_Service_WorkspaceEvents_ImplicitOAuthFlow');
