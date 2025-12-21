<?php


namespace Google\Service\Connectors;

class AuthorizationCodeLink extends \Google\Collection
{
  protected $collection_key = 'scopes';
  
  public $scopes;
  
  public $uri;

  
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  
  public function getScopes()
  {
    return $this->scopes;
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


class_alias(AuthorizationCodeLink::class, 'Google_Service_Connectors_AuthorizationCodeLink');
