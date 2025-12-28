<?php


namespace Google\Service\AccessContextManager;

class IngressTo extends \Google\Collection
{
  protected $collection_key = 'roles';
  protected $operationsType = ApiOperation::class;
  protected $operationsDataType = 'array';
  
  public $resources;
  
  public $roles;

  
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


class_alias(IngressTo::class, 'Google_Service_AccessContextManager_IngressTo');
