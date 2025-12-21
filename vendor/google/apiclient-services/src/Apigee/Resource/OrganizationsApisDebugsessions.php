<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1ListApiDebugSessionsResponse;


class OrganizationsApisDebugsessions extends \Google\Service\Resource
{
  
  public function listOrganizationsApisDebugsessions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApigeeV1ListApiDebugSessionsResponse::class);
  }
}


class_alias(OrganizationsApisDebugsessions::class, 'Google_Service_Apigee_Resource_OrganizationsApisDebugsessions');
