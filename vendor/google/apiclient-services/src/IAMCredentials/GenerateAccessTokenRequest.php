<?php


namespace Google\Service\IAMCredentials;

class GenerateAccessTokenRequest extends \Google\Collection
{
  protected $collection_key = 'scope';
  
  public $delegates;
  
  public $lifetime;
  
  public $scope;

  
  public function setDelegates($delegates)
  {
    $this->delegates = $delegates;
  }
  
  public function getDelegates()
  {
    return $this->delegates;
  }
  
  public function setLifetime($lifetime)
  {
    $this->lifetime = $lifetime;
  }
  
  public function getLifetime()
  {
    return $this->lifetime;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(GenerateAccessTokenRequest::class, 'Google_Service_IAMCredentials_GenerateAccessTokenRequest');
