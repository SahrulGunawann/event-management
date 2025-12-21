<?php


namespace Google\Service\Dataproc\Resource;

use Google\Service\Dataproc\NodeGroup;
use Google\Service\Dataproc\Operation;
use Google\Service\Dataproc\RepairNodeGroupRequest;
use Google\Service\Dataproc\ResizeNodeGroupRequest;


class ProjectsRegionsClustersNodeGroups extends \Google\Service\Resource
{
  
  public function create($parent, NodeGroup $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], NodeGroup::class);
  }
  
  public function repair($name, RepairNodeGroupRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('repair', [$params], Operation::class);
  }
  
  public function resize($name, ResizeNodeGroupRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resize', [$params], Operation::class);
  }
}


class_alias(ProjectsRegionsClustersNodeGroups::class, 'Google_Service_Dataproc_Resource_ProjectsRegionsClustersNodeGroups');
