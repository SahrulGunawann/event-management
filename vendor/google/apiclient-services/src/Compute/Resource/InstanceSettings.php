<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\InstanceSettings as InstanceSettingsModel;
use Google\Service\Compute\Operation;


class InstanceSettings extends \Google\Service\Resource
{
  
  public function get($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], InstanceSettingsModel::class);
  }
  
  public function patch($project, $zone, InstanceSettingsModel $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(InstanceSettings::class, 'Google_Service_Compute_Resource_InstanceSettings');
