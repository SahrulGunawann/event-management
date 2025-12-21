<?php


namespace Google\Service\Solar\Resource;

use Google\Service\Solar\DataLayers as DataLayersModel;


class DataLayers extends \Google\Service\Resource
{
  
  public function get($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DataLayersModel::class);
  }
}


class_alias(DataLayers::class, 'Google_Service_Solar_Resource_DataLayers');
