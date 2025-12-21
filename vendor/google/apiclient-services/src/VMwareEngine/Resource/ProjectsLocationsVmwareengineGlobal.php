<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\DnsBindPermission;


class ProjectsLocationsVmwareengineGlobal extends \Google\Service\Resource
{
  
  public function getDnsBindPermission($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getDnsBindPermission', [$params], DnsBindPermission::class);
  }
}


class_alias(ProjectsLocationsVmwareengineGlobal::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsVmwareengineGlobal');
