<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1DebugSession;
use Google\Service\Apigee\GoogleCloudApigeeV1ListDebugSessionsResponse;
use Google\Service\Apigee\GoogleProtobufEmpty;


class OrganizationsEnvironmentsApisRevisionsDebugsessions extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApigeeV1DebugSession $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApigeeV1DebugSession::class);
  }
  
  public function deleteData($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('deleteData', [$params], GoogleProtobufEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApigeeV1DebugSession::class);
  }
  
  public function listOrganizationsEnvironmentsApisRevisionsDebugsessions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApigeeV1ListDebugSessionsResponse::class);
  }
}


class_alias(OrganizationsEnvironmentsApisRevisionsDebugsessions::class, 'Google_Service_Apigee_Resource_OrganizationsEnvironmentsApisRevisionsDebugsessions');
