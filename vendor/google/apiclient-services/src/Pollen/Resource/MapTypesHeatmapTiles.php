<?php


namespace Google\Service\Pollen\Resource;

use Google\Service\Pollen\HttpBody;


class MapTypesHeatmapTiles extends \Google\Service\Resource
{
  
  public function lookupHeatmapTile($mapType, $zoom, $x, $y, $optParams = [])
  {
    $params = ['mapType' => $mapType, 'zoom' => $zoom, 'x' => $x, 'y' => $y];
    $params = array_merge($params, $optParams);
    return $this->call('lookupHeatmapTile', [$params], HttpBody::class);
  }
}


class_alias(MapTypesHeatmapTiles::class, 'Google_Service_Pollen_Resource_MapTypesHeatmapTiles');
