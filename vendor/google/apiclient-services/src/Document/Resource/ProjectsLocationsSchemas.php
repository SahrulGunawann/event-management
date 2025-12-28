<?php


namespace Google\Service\Document\Resource;

use Google\Service\Document\GoogleCloudDocumentaiV1ListSchemasResponse;
use Google\Service\Document\GoogleCloudDocumentaiV1NextSchema;
use Google\Service\Document\GoogleLongrunningOperation;


class ProjectsLocationsSchemas extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudDocumentaiV1NextSchema $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudDocumentaiV1NextSchema::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDocumentaiV1NextSchema::class);
  }
  
  public function listProjectsLocationsSchemas($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDocumentaiV1ListSchemasResponse::class);
  }
  
  public function patch($name, GoogleCloudDocumentaiV1NextSchema $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudDocumentaiV1NextSchema::class);
  }
}


class_alias(ProjectsLocationsSchemas::class, 'Google_Service_Document_Resource_ProjectsLocationsSchemas');
