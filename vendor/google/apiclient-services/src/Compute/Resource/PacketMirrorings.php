<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\PacketMirroring;
use Google\Service\Compute\PacketMirroringAggregatedList;
use Google\Service\Compute\PacketMirroringList;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;


class PacketMirrorings extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], PacketMirroringAggregatedList::class);
  }
  
  public function delete($project, $region, $packetMirroring, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'packetMirroring' => $packetMirroring];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $packetMirroring, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'packetMirroring' => $packetMirroring];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PacketMirroring::class);
  }
  
  public function insert($project, $region, PacketMirroring $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listPacketMirrorings($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PacketMirroringList::class);
  }
  
  public function patch($project, $region, $packetMirroring, PacketMirroring $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'packetMirroring' => $packetMirroring, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function testIamPermissions($project, $region, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(PacketMirrorings::class, 'Google_Service_Compute_Resource_PacketMirrorings');
