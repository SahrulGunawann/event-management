<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\RegionSetLabelsRequest;
use Google\Service\Compute\VpnTunnel;
use Google\Service\Compute\VpnTunnelAggregatedList;
use Google\Service\Compute\VpnTunnelList;


class VpnTunnels extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], VpnTunnelAggregatedList::class);
  }
  
  public function delete($project, $region, $vpnTunnel, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'vpnTunnel' => $vpnTunnel];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $vpnTunnel, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'vpnTunnel' => $vpnTunnel];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], VpnTunnel::class);
  }
  
  public function insert($project, $region, VpnTunnel $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listVpnTunnels($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VpnTunnelList::class);
  }
  
  public function setLabels($project, $region, $resource, RegionSetLabelsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setLabels', [$params], Operation::class);
  }
}


class_alias(VpnTunnels::class, 'Google_Service_Compute_Resource_VpnTunnels');
