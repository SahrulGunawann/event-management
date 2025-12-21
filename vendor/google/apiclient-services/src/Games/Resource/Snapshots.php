<?php


namespace Google\Service\Games\Resource;

use Google\Service\Games\Snapshot;
use Google\Service\Games\SnapshotListResponse;


class Snapshots extends \Google\Service\Resource
{
  
  public function get($snapshotId, $optParams = [])
  {
    $params = ['snapshotId' => $snapshotId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Snapshot::class);
  }
  
  public function listSnapshots($playerId, $optParams = [])
  {
    $params = ['playerId' => $playerId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SnapshotListResponse::class);
  }
}


class_alias(Snapshots::class, 'Google_Service_Games_Resource_Snapshots');
