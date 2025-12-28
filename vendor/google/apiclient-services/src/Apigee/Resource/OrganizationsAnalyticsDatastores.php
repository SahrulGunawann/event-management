<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1Datastore;
use Google\Service\Apigee\GoogleCloudApigeeV1ListDatastoresResponse;
use Google\Service\Apigee\GoogleCloudApigeeV1TestDatastoreResponse;
use Google\Service\Apigee\GoogleProtobufEmpty;


class OrganizationsAnalyticsDatastores extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApigeeV1Datastore $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApigeeV1Datastore::class);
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
    return $this->call('get', [$params], GoogleCloudApigeeV1Datastore::class);
  }
  
  public function listOrganizationsAnalyticsDatastores($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApigeeV1ListDatastoresResponse::class);
  }
  
  public function test($parent, GoogleCloudApigeeV1Datastore $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('test', [$params], GoogleCloudApigeeV1TestDatastoreResponse::class);
  }
  
  public function update($name, GoogleCloudApigeeV1Datastore $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], GoogleCloudApigeeV1Datastore::class);
  }
}


class_alias(OrganizationsAnalyticsDatastores::class, 'Google_Service_Apigee_Resource_OrganizationsAnalyticsDatastores');
