<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\InstanceGroupManagerResizeRequest;
use Google\Service\Compute\InstanceGroupManagerResizeRequestsListResponse;
use Google\Service\Compute\Operation;


class InstanceGroupManagerResizeRequests extends \Google\Service\Resource
{
  
  public function cancel($project, $zone, $instanceGroupManager, $resizeRequest, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'instanceGroupManager' => $instanceGroupManager, 'resizeRequest' => $resizeRequest];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], Operation::class);
  }
  
  public function delete($project, $zone, $instanceGroupManager, $resizeRequest, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'instanceGroupManager' => $instanceGroupManager, 'resizeRequest' => $resizeRequest];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $zone, $instanceGroupManager, $resizeRequest, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'instanceGroupManager' => $instanceGroupManager, 'resizeRequest' => $resizeRequest];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], InstanceGroupManagerResizeRequest::class);
  }
  
  public function insert($project, $zone, $instanceGroupManager, InstanceGroupManagerResizeRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'instanceGroupManager' => $instanceGroupManager, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listInstanceGroupManagerResizeRequests($project, $zone, $instanceGroupManager, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'instanceGroupManager' => $instanceGroupManager];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], InstanceGroupManagerResizeRequestsListResponse::class);
  }
}


class_alias(InstanceGroupManagerResizeRequests::class, 'Google_Service_Compute_Resource_InstanceGroupManagerResizeRequests');
