<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\CrossSiteNetwork;
use Google\Service\Compute\CrossSiteNetworkList;
use Google\Service\Compute\Operation;


class CrossSiteNetworks extends \Google\Service\Resource
{
  
  public function delete($project, $crossSiteNetwork, $optParams = [])
  {
    $params = ['project' => $project, 'crossSiteNetwork' => $crossSiteNetwork];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $crossSiteNetwork, $optParams = [])
  {
    $params = ['project' => $project, 'crossSiteNetwork' => $crossSiteNetwork];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CrossSiteNetwork::class);
  }
  
  public function insert($project, CrossSiteNetwork $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listCrossSiteNetworks($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CrossSiteNetworkList::class);
  }
  
  public function patch($project, $crossSiteNetwork, CrossSiteNetwork $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'crossSiteNetwork' => $crossSiteNetwork, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(CrossSiteNetworks::class, 'Google_Service_Compute_Resource_CrossSiteNetworks');
