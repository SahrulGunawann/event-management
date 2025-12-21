<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\GrantDnsBindPermissionRequest;
use Google\Service\VMwareEngine\Operation;
use Google\Service\VMwareEngine\RevokeDnsBindPermissionRequest;


class ProjectsLocationsVmwareengineGlobalDnsBindPermission extends \Google\Service\Resource
{
  
  public function grant($name, GrantDnsBindPermissionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('grant', [$params], Operation::class);
  }
  
  public function revoke($name, RevokeDnsBindPermissionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('revoke', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsVmwareengineGlobalDnsBindPermission::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsVmwareengineGlobalDnsBindPermission');
