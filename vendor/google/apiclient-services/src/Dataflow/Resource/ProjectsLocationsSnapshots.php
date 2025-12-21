<?php


namespace Google\Service\Dataflow\Resource;

use Google\Service\Dataflow\DeleteSnapshotResponse;
use Google\Service\Dataflow\ListSnapshotsResponse;
use Google\Service\Dataflow\Snapshot;


class ProjectsLocationsSnapshots extends \Google\Service\Resource
{
  
  public function delete($projectId, $location, $snapshotId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'location' => $location, 'snapshotId' => $snapshotId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], DeleteSnapshotResponse::class);
  }
  
  public function get($projectId, $location, $snapshotId, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'location' => $location, 'snapshotId' => $snapshotId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Snapshot::class);
  }
  
  public function listProjectsLocationsSnapshots($projectId, $location, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'location' => $location];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSnapshotsResponse::class);
  }
}


class_alias(ProjectsLocationsSnapshots::class, 'Google_Service_Dataflow_Resource_ProjectsLocationsSnapshots');
