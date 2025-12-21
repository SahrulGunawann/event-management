<?php


namespace Google\Service\SecurityCommandCenter\Resource;

use Google\Service\SecurityCommandCenter\OrganizationSettings;


class Organizations extends \Google\Service\Resource
{
  
  public function getOrganizationSettings($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getOrganizationSettings', [$params], OrganizationSettings::class);
  }
  
  public function updateOrganizationSettings($name, OrganizationSettings $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateOrganizationSettings', [$params], OrganizationSettings::class);
  }
}


class_alias(Organizations::class, 'Google_Service_SecurityCommandCenter_Resource_Organizations');
