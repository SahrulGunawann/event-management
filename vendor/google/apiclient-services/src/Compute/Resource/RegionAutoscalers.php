<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Autoscaler;
use Google\Service\Compute\Operation;
use Google\Service\Compute\RegionAutoscalerList;


class RegionAutoscalers extends \Google\Service\Resource
{
  
  public function delete($project, $region, $autoscaler, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'autoscaler' => $autoscaler];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $autoscaler, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'autoscaler' => $autoscaler];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Autoscaler::class);
  }
  
  public function insert($project, $region, Autoscaler $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listRegionAutoscalers($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], RegionAutoscalerList::class);
  }
  
  public function patch($project, $region, Autoscaler $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function update($project, $region, Autoscaler $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}


class_alias(RegionAutoscalers::class, 'Google_Service_Compute_Resource_RegionAutoscalers');
