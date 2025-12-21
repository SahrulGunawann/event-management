<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Autoscaler;
use Google\Service\Compute\AutoscalerAggregatedList;
use Google\Service\Compute\AutoscalerList;
use Google\Service\Compute\Operation;


class Autoscalers extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], AutoscalerAggregatedList::class);
  }
  
  public function delete($project, $zone, $autoscaler, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'autoscaler' => $autoscaler];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $zone, $autoscaler, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'autoscaler' => $autoscaler];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Autoscaler::class);
  }
  
  public function insert($project, $zone, Autoscaler $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listAutoscalers($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AutoscalerList::class);
  }
  
  public function patch($project, $zone, Autoscaler $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function update($project, $zone, Autoscaler $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}


class_alias(Autoscalers::class, 'Google_Service_Compute_Resource_Autoscalers');
