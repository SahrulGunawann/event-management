<?php


namespace Google\Service\Solar\Resource;

use Google\Service\Solar\BuildingInsights as BuildingInsightsModel;


class BuildingInsights extends \Google\Service\Resource
{
  
  public function findClosest($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('findClosest', [$params], BuildingInsightsModel::class);
  }
}


class_alias(BuildingInsights::class, 'Google_Service_Solar_Resource_BuildingInsights');
