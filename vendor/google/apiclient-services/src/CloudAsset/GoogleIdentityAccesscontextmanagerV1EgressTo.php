<?php


namespace Google\Service\CloudAsset;

class GoogleIdentityAccesscontextmanagerV1EgressTo extends \Google\Collection
{
  protected $collection_key = 'roles';
  
  public $externalResources;
  protected $operationsType = GoogleIdentityAccesscontextmanagerV1ApiOperation::class;
  protected $operationsDataType = 'array';
  
  public $resources;
  
  public $roles;

  
  public function setExternalResources($externalResources)
  {
    $this->externalResources = $externalResources;
  }
  
  public function getExternalResources()
  {
    return $this->externalResources;
  }
  
  public function setOperations($operations)
  {
    $this->operations = $operations;
  }
  
  public function getOperations()
  {
    return $this->operations;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setRoles($roles)
  {
    $this->roles = $roles;
  }
  
  public function getRoles()
  {
    return $this->roles;
  }
}


class_alias(GoogleIdentityAccesscontextmanagerV1EgressTo::class, 'Google_Service_CloudAsset_GoogleIdentityAccesscontextmanagerV1EgressTo');
