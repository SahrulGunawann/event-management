<?php


namespace Google\Service\Apigateway;

class ApigatewayTestIamPermissionsResponse extends \Google\Collection
{
  protected $collection_key = 'permissions';
  
  public $permissions;

  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
}


class_alias(ApigatewayTestIamPermissionsResponse::class, 'Google_Service_Apigateway_ApigatewayTestIamPermissionsResponse');
