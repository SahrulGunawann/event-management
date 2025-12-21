<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Layersummaries;
use Google\Service\Books\Layersummary;


class Layers extends \Google\Service\Resource
{
  
  public function get($volumeId, $summaryId, $optParams = [])
  {
    $params = ['volumeId' => $volumeId, 'summaryId' => $summaryId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Layersummary::class);
  }
  
  public function listLayers($volumeId, $optParams = [])
  {
    $params = ['volumeId' => $volumeId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Layersummaries::class);
  }
}


class_alias(Layers::class, 'Google_Service_Books_Resource_Layers');
