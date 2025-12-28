<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\SnapshotSettings as SnapshotSettingsModel;


class SnapshotSettings extends \Google\Service\Resource
{
  
  public function get($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SnapshotSettingsModel::class);
  }
  
  public function patch($project, SnapshotSettingsModel $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(SnapshotSettings::class, 'Google_Service_Compute_Resource_SnapshotSettings');
