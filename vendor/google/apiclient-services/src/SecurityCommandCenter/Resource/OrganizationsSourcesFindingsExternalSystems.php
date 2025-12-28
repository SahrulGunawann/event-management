<?php


namespace Google\Service\SecurityCommandCenter\Resource;

use Google\Service\SecurityCommandCenter\GoogleCloudSecuritycenterV1ExternalSystem;


class OrganizationsSourcesFindingsExternalSystems extends \Google\Service\Resource
{
  
  public function patch($name, GoogleCloudSecuritycenterV1ExternalSystem $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudSecuritycenterV1ExternalSystem::class);
  }
}


class_alias(OrganizationsSourcesFindingsExternalSystems::class, 'Google_Service_SecurityCommandCenter_Resource_OrganizationsSourcesFindingsExternalSystems');
