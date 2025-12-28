<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\WireGroup;
use Google\Service\Compute\WireGroupList;


class WireGroups extends \Google\Service\Resource
{
  
  public function delete($project, $crossSiteNetwork, $wireGroup, $optParams = [])
  {
    $params = ['project' => $project, 'crossSiteNetwork' => $crossSiteNetwork, 'wireGroup' => $wireGroup];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $crossSiteNetwork, $wireGroup, $optParams = [])
  {
    $params = ['project' => $project, 'crossSiteNetwork' => $crossSiteNetwork, 'wireGroup' => $wireGroup];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], WireGroup::class);
  }
  
  public function insert($project, $crossSiteNetwork, WireGroup $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'crossSiteNetwork' => $crossSiteNetwork, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listWireGroups($project, $crossSiteNetwork, $optParams = [])
  {
    $params = ['project' => $project, 'crossSiteNetwork' => $crossSiteNetwork];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], WireGroupList::class);
  }
  
  public function patch($project, $crossSiteNetwork, $wireGroup, WireGroup $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'crossSiteNetwork' => $crossSiteNetwork, 'wireGroup' => $wireGroup, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(WireGroups::class, 'Google_Service_Compute_Resource_WireGroups');
