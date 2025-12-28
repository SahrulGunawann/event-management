<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\AcceleratorType;
use Google\Service\Compute\AcceleratorTypeAggregatedList;
use Google\Service\Compute\AcceleratorTypeList;


class AcceleratorTypes extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], AcceleratorTypeAggregatedList::class);
  }
  
  public function get($project, $zone, $acceleratorType, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'acceleratorType' => $acceleratorType];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AcceleratorType::class);
  }
  
  public function listAcceleratorTypes($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AcceleratorTypeList::class);
  }
}


class_alias(AcceleratorTypes::class, 'Google_Service_Compute_Resource_AcceleratorTypes');
