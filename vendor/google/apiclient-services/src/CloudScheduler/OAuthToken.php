<?php


namespace Google\Service\CloudScheduler;

class OAuthToken extends \Google\Model
{
  
  public $scope;
  
  public $serviceAccountEmail;

  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
}


class_alias(OAuthToken::class, 'Google_Service_CloudScheduler_OAuthToken');
