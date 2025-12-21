<?php


namespace Google\Service\NetAppFiles\Resource;

use Google\Service\NetAppFiles\EstablishPeeringRequest;
use Google\Service\NetAppFiles\ListReplicationsResponse;
use Google\Service\NetAppFiles\Operation;
use Google\Service\NetAppFiles\Replication;
use Google\Service\NetAppFiles\ResumeReplicationRequest;
use Google\Service\NetAppFiles\ReverseReplicationDirectionRequest;
use Google\Service\NetAppFiles\StopReplicationRequest;
use Google\Service\NetAppFiles\SyncReplicationRequest;


class ProjectsLocationsVolumesReplications extends \Google\Service\Resource
{
  
  public function create($parent, Replication $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function establishPeering($name, EstablishPeeringRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('establishPeering', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Replication::class);
  }
  
  public function listProjectsLocationsVolumesReplications($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListReplicationsResponse::class);
  }
  
  public function patch($name, Replication $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function resume($name, ResumeReplicationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resume', [$params], Operation::class);
  }
  
  public function reverseDirection($name, ReverseReplicationDirectionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reverseDirection', [$params], Operation::class);
  }
  
  public function stop($name, StopReplicationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('stop', [$params], Operation::class);
  }
  
  public function sync($name, SyncReplicationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('sync', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsVolumesReplications::class, 'Google_Service_NetAppFiles_Resource_ProjectsLocationsVolumesReplications');
