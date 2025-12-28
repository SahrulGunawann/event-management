<?php


namespace Google\Service\DataprocMetastore\Resource;

use Google\Service\DataprocMetastore\GoogleCloudMetastoreV2AlterMetadataResourceLocationRequest;
use Google\Service\DataprocMetastore\GoogleCloudMetastoreV2AlterTablePropertiesRequest;
use Google\Service\DataprocMetastore\GoogleCloudMetastoreV2ExportMetadataRequest;
use Google\Service\DataprocMetastore\GoogleCloudMetastoreV2ImportMetadataRequest;
use Google\Service\DataprocMetastore\GoogleCloudMetastoreV2ListServicesResponse;
use Google\Service\DataprocMetastore\GoogleCloudMetastoreV2MoveTableToDatabaseRequest;
use Google\Service\DataprocMetastore\GoogleCloudMetastoreV2QueryMetadataRequest;
use Google\Service\DataprocMetastore\GoogleCloudMetastoreV2RestoreServiceRequest;
use Google\Service\DataprocMetastore\GoogleCloudMetastoreV2Service;
use Google\Service\DataprocMetastore\GoogleLongrunningOperation;


class ProjectsLocationsServices extends \Google\Service\Resource
{
  
  public function alterLocation($service, GoogleCloudMetastoreV2AlterMetadataResourceLocationRequest $postBody, $optParams = [])
  {
    $params = ['service' => $service, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('alterLocation', [$params], GoogleLongrunningOperation::class);
  }
  
  public function alterTableProperties($service, GoogleCloudMetastoreV2AlterTablePropertiesRequest $postBody, $optParams = [])
  {
    $params = ['service' => $service, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('alterTableProperties', [$params], GoogleLongrunningOperation::class);
  }
  
  public function create($parent, GoogleCloudMetastoreV2Service $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleLongrunningOperation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function exportMetadata($service, GoogleCloudMetastoreV2ExportMetadataRequest $postBody, $optParams = [])
  {
    $params = ['service' => $service, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('exportMetadata', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudMetastoreV2Service::class);
  }
  
  public function importMetadata($name, GoogleCloudMetastoreV2ImportMetadataRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('importMetadata', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listProjectsLocationsServices($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudMetastoreV2ListServicesResponse::class);
  }
  
  public function moveTableToDatabase($service, GoogleCloudMetastoreV2MoveTableToDatabaseRequest $postBody, $optParams = [])
  {
    $params = ['service' => $service, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('moveTableToDatabase', [$params], GoogleLongrunningOperation::class);
  }
  
  public function patch($name, GoogleCloudMetastoreV2Service $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleLongrunningOperation::class);
  }
  
  public function queryMetadata($service, GoogleCloudMetastoreV2QueryMetadataRequest $postBody, $optParams = [])
  {
    $params = ['service' => $service, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('queryMetadata', [$params], GoogleLongrunningOperation::class);
  }
  
  public function restore($service, GoogleCloudMetastoreV2RestoreServiceRequest $postBody, $optParams = [])
  {
    $params = ['service' => $service, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('restore', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsServices::class, 'Google_Service_DataprocMetastore_Resource_ProjectsLocationsServices');
