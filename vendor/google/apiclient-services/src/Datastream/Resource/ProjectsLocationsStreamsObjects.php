<?php


namespace Google\Service\Datastream\Resource;

use Google\Service\Datastream\ListStreamObjectsResponse;
use Google\Service\Datastream\LookupStreamObjectRequest;
use Google\Service\Datastream\StartBackfillJobRequest;
use Google\Service\Datastream\StartBackfillJobResponse;
use Google\Service\Datastream\StopBackfillJobRequest;
use Google\Service\Datastream\StopBackfillJobResponse;
use Google\Service\Datastream\StreamObject;


class ProjectsLocationsStreamsObjects extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], StreamObject::class);
  }
  
  public function listProjectsLocationsStreamsObjects($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListStreamObjectsResponse::class);
  }
  
  public function lookup($parent, LookupStreamObjectRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('lookup', [$params], StreamObject::class);
  }
  
  public function startBackfillJob($object, StartBackfillJobRequest $postBody, $optParams = [])
  {
    $params = ['object' => $object, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('startBackfillJob', [$params], StartBackfillJobResponse::class);
  }
  
  public function stopBackfillJob($object, StopBackfillJobRequest $postBody, $optParams = [])
  {
    $params = ['object' => $object, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('stopBackfillJob', [$params], StopBackfillJobResponse::class);
  }
}


class_alias(ProjectsLocationsStreamsObjects::class, 'Google_Service_Datastream_Resource_ProjectsLocationsStreamsObjects');
