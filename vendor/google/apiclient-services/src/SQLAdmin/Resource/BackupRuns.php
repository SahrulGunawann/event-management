<?php


namespace Google\Service\SQLAdmin\Resource;

use Google\Service\SQLAdmin\BackupRun;
use Google\Service\SQLAdmin\BackupRunsListResponse;
use Google\Service\SQLAdmin\Operation;


class BackupRuns extends \Google\Service\Resource
{
  
  public function delete($project, $instance, $id, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $instance, $id, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], BackupRun::class);
  }
  
  public function insert($project, $instance, BackupRun $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listBackupRuns($project, $instance, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], BackupRunsListResponse::class);
  }
}


class_alias(BackupRuns::class, 'Google_Service_SQLAdmin_Resource_BackupRuns');
