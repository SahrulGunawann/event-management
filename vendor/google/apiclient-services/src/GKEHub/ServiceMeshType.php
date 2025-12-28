<?php


namespace Google\Service\GKEHub;

class ServiceMeshType extends \Google\Model
{
  
  public $code;
  
  public $displayName;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(ServiceMeshType::class, 'Google_Service_GKEHub_ServiceMeshType');
