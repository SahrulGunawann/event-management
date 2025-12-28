<?php


namespace Google\Service\Document\Resource;

use Google\Service\Document\GoogleCloudDocumentaiV1GenerateSchemaVersionRequest;
use Google\Service\Document\GoogleCloudDocumentaiV1GenerateSchemaVersionResponse;
use Google\Service\Document\GoogleCloudDocumentaiV1ListSchemaVersionsResponse;
use Google\Service\Document\GoogleCloudDocumentaiV1SchemaVersion;
use Google\Service\Document\GoogleLongrunningOperation;


class ProjectsLocationsSchemasSchemaVersions extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudDocumentaiV1SchemaVersion $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudDocumentaiV1SchemaVersion::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function generate($parent, GoogleCloudDocumentaiV1GenerateSchemaVersionRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generate', [$params], GoogleCloudDocumentaiV1GenerateSchemaVersionResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDocumentaiV1SchemaVersion::class);
  }
  
  public function listProjectsLocationsSchemasSchemaVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDocumentaiV1ListSchemaVersionsResponse::class);
  }
  
  public function patch($name, GoogleCloudDocumentaiV1SchemaVersion $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudDocumentaiV1SchemaVersion::class);
  }
}


class_alias(ProjectsLocationsSchemasSchemaVersions::class, 'Google_Service_Document_Resource_ProjectsLocationsSchemasSchemaVersions');
