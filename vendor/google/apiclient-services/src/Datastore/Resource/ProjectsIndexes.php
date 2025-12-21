<?php


namespace Google\Service\Datastore\Resource;

use Google\Service\Datastore\GoogleDatastoreAdminV1Index;
use Google\Service\Datastore\GoogleDatastoreAdminV1ListIndexesResponse;
use Google\Service\Datastore\GoogleLongrunningOperation;


class ProjectsIndexes extends \Google\Service\Resource
{
  
  public function create($projectId, GoogleDatastoreAdminV1Index $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleLongrunningOperation::class);
  }
  
  public function delete($projectId, $indexId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'indexId' => $indexId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($projectId, $indexId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'indexId' => $indexId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleDatastoreAdminV1Index::class);
  }
  
  public function listProjectsIndexes($projectId, $optParams = [])
  {
    $params = ['projectId' => $projectId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleDatastoreAdminV1ListIndexesResponse::class);
  }
}


class_alias(ProjectsIndexes::class, 'Google_Service_Datastore_Resource_ProjectsIndexes');
