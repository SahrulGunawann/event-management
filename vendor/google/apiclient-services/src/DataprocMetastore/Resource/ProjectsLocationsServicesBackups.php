<?php


namespace Google\Service\DataprocMetastore\Resource;

use Google\Service\DataprocMetastore\GoogleCloudMetastoreV2Backup;
use Google\Service\DataprocMetastore\GoogleCloudMetastoreV2ListBackupsResponse;
use Google\Service\DataprocMetastore\GoogleLongrunningOperation;


class ProjectsLocationsServicesBackups extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudMetastoreV2Backup $postBody, $optParams = [])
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
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudMetastoreV2Backup::class);
  }
  
  public function listProjectsLocationsServicesBackups($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudMetastoreV2ListBackupsResponse::class);
  }
}


class_alias(ProjectsLocationsServicesBackups::class, 'Google_Service_DataprocMetastore_Resource_ProjectsLocationsServicesBackups');
