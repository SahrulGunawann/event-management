<?php


namespace Google\Service\TPU;

class ServiceAccount extends \Google\Collection
{
  protected $collection_key = 'scope';
  
  public $email;
  
  public $scope;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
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


class_alias(ServiceAccount::class, 'Google_Service_TPU_ServiceAccount');
