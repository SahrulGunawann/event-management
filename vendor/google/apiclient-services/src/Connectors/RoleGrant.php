<?php


namespace Google\Service\Connectors;

class RoleGrant extends \Google\Collection
{
  protected $collection_key = 'roles';
  
  public $helperTextTemplate;
  
  public $principal;
  protected $resourceType = ConnectorsResource::class;
  protected $resourceDataType = '';
  
  public $roles;

  
  public function setHelperTextTemplate($helperTextTemplate)
  {
    $this->helperTextTemplate = $helperTextTemplate;
  }
  
  public function getHelperTextTemplate()
  {
    return $this->helperTextTemplate;
  }
  
  public function setPrincipal($principal)
  {
    $this->principal = $principal;
  }
  
  public function getPrincipal()
  {
    return $this->principal;
  }
  
  public function setResource(ConnectorsResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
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


class_alias(RoleGrant::class, 'Google_Service_Connectors_RoleGrant');
