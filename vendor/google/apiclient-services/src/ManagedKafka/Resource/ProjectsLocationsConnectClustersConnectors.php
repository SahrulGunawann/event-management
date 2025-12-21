<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\Connector;
use Google\Service\ManagedKafka\ListConnectorsResponse;
use Google\Service\ManagedKafka\ManagedkafkaEmpty;
use Google\Service\ManagedKafka\PauseConnectorRequest;
use Google\Service\ManagedKafka\PauseConnectorResponse;
use Google\Service\ManagedKafka\RestartConnectorRequest;
use Google\Service\ManagedKafka\RestartConnectorResponse;
use Google\Service\ManagedKafka\ResumeConnectorRequest;
use Google\Service\ManagedKafka\ResumeConnectorResponse;
use Google\Service\ManagedKafka\StopConnectorRequest;
use Google\Service\ManagedKafka\StopConnectorResponse;


class ProjectsLocationsConnectClustersConnectors extends \Google\Service\Resource
{
  
  public function create($parent, Connector $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Connector::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ManagedkafkaEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Connector::class);
  }
  
  public function listProjectsLocationsConnectClustersConnectors($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListConnectorsResponse::class);
  }
  
  public function patch($name, Connector $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Connector::class);
  }
  
  public function pause($name, PauseConnectorRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('pause', [$params], PauseConnectorResponse::class);
  }
  
  public function restart($name, RestartConnectorRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('restart', [$params], RestartConnectorResponse::class);
  }
  
  public function resume($name, ResumeConnectorRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resume', [$params], ResumeConnectorResponse::class);
  }
  
  public function stop($name, StopConnectorRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('stop', [$params], StopConnectorResponse::class);
  }
}


class_alias(ProjectsLocationsConnectClustersConnectors::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsConnectClustersConnectors');
