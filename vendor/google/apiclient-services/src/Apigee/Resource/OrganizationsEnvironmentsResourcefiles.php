<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleApiHttpBody;
use Google\Service\Apigee\GoogleCloudApigeeV1ListEnvironmentResourcesResponse;
use Google\Service\Apigee\GoogleCloudApigeeV1ResourceFile;


class OrganizationsEnvironmentsResourcefiles extends \Google\Service\Resource
{
  
  public function create($parent, GoogleApiHttpBody $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApigeeV1ResourceFile::class);
  }
  
  public function delete($parent, $type, $name, $optParams = [])
  {
    $params = ['parent' => $parent, 'type' => $type, 'name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleCloudApigeeV1ResourceFile::class);
  }
  
  public function get($parent, $type, $name, $optParams = [])
  {
    $params = ['parent' => $parent, 'type' => $type, 'name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleApiHttpBody::class);
  }
  
  public function listOrganizationsEnvironmentsResourcefiles($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApigeeV1ListEnvironmentResourcesResponse::class);
  }
  
  public function listEnvironmentResources($parent, $type, $optParams = [])
  {
    $params = ['parent' => $parent, 'type' => $type];
    $params = array_merge($params, $optParams);
    return $this->call('listEnvironmentResources', [$params], GoogleCloudApigeeV1ListEnvironmentResourcesResponse::class);
  }
  
  public function update($parent, $type, $name, GoogleApiHttpBody $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'type' => $type, 'name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], GoogleCloudApigeeV1ResourceFile::class);
  }
}


class_alias(OrganizationsEnvironmentsResourcefiles::class, 'Google_Service_Apigee_Resource_OrganizationsEnvironmentsResourcefiles');
