<?php


namespace Google\Service\Compute;

class NetworkProfileLocation extends \Google\Model
{
  public const SCOPE_REGION = 'REGION';
  public const SCOPE_ZONE = 'ZONE';
  
  public $name;
  
  public $scope;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(NetworkProfileLocation::class, 'Google_Service_Compute_NetworkProfileLocation');
