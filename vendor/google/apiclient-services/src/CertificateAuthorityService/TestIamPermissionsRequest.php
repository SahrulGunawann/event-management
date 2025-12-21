<?php


namespace Google\Service\CertificateAuthorityService;

class TestIamPermissionsRequest extends \Google\Collection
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


class_alias(TestIamPermissionsRequest::class, 'Google_Service_CertificateAuthorityService_TestIamPermissionsRequest');
