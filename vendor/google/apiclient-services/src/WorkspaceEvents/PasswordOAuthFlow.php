<?php


namespace Google\Service\WorkspaceEvents;

class PasswordOAuthFlow extends \Google\Model
{
  
  public $refreshUrl;
  
  public $scopes;
  
  public $tokenUrl;

  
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


class_alias(PasswordOAuthFlow::class, 'Google_Service_WorkspaceEvents_PasswordOAuthFlow');
