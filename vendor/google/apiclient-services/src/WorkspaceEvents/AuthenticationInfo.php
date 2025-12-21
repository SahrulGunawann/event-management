<?php


namespace Google\Service\WorkspaceEvents;

class AuthenticationInfo extends \Google\Collection
{
  protected $collection_key = 'schemes';
  
  public $credentials;
  
  public $schemes;

  
  public function setCredentials($credentials)
  {
    $this->credentials = $credentials;
  }
  
  public function getCredentials()
  {
    return $this->credentials;
  }
  
  public function setSchemes($schemes)
  {
    $this->schemes = $schemes;
  }
  
  public function getSchemes()
  {
    return $this->schemes;
  }
}


class_alias(AuthenticationInfo::class, 'Google_Service_WorkspaceEvents_AuthenticationInfo');
