<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Volumeannotation;
use Google\Service\Books\Volumeannotations;


class LayersVolumeAnnotations extends \Google\Service\Resource
{
  
  public function get($volumeId, $layerId, $annotationId, $optParams = [])
  {
    $params = ['volumeId' => $volumeId, 'layerId' => $layerId, 'annotationId' => $annotationId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Volumeannotation::class);
  }
  
  public function listLayersVolumeAnnotations($volumeId, $layerId, $contentVersion, $optParams = [])
  {
    $params = ['volumeId' => $volumeId, 'layerId' => $layerId, 'contentVersion' => $contentVersion];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Volumeannotations::class);
  }
}


class_alias(LayersVolumeAnnotations::class, 'Google_Service_Books_Resource_LayersVolumeAnnotations');
