<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1DebugSessionTransaction;


class OrganizationsEnvironmentsApisRevisionsDebugsessionsData extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApigeeV1DebugSessionTransaction::class);
  }
}


class_alias(OrganizationsEnvironmentsApisRevisionsDebugsessionsData::class, 'Google_Service_Apigee_Resource_OrganizationsEnvironmentsApisRevisionsDebugsessionsData');
