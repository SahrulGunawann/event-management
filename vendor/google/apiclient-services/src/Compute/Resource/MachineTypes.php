<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\MachineType;
use Google\Service\Compute\MachineTypeAggregatedList;
use Google\Service\Compute\MachineTypeList;


class MachineTypes extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], MachineTypeAggregatedList::class);
  }
  
  public function get($project, $zone, $machineType, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'machineType' => $machineType];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MachineType::class);
  }
  
  public function listMachineTypes($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], MachineTypeList::class);
  }
}


class_alias(MachineTypes::class, 'Google_Service_Compute_Resource_MachineTypes');
