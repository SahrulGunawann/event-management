<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1ListTraceConfigOverridesResponse;
use Google\Service\Apigee\GoogleCloudApigeeV1TraceConfigOverride;
use Google\Service\Apigee\GoogleProtobufEmpty;


class OrganizationsEnvironmentsTraceConfigOverrides extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApigeeV1TraceConfigOverride $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApigeeV1TraceConfigOverride::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApigeeV1TraceConfigOverride::class);
  }
  
  public function listOrganizationsEnvironmentsTraceConfigOverrides($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApigeeV1ListTraceConfigOverridesResponse::class);
  }
  
  public function patch($name, GoogleCloudApigeeV1TraceConfigOverride $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudApigeeV1TraceConfigOverride::class);
  }
}


class_alias(OrganizationsEnvironmentsTraceConfigOverrides::class, 'Google_Service_Apigee_Resource_OrganizationsEnvironmentsTraceConfigOverrides');
