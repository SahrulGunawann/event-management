<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Annotationsdata;
use Google\Service\Books\DictionaryAnnotationdata;


class LayersAnnotationData extends \Google\Service\Resource
{
  
  public function get($volumeId, $layerId, $annotationDataId, $contentVersion, $optParams = [])
  {
    $params = ['volumeId' => $volumeId, 'layerId' => $layerId, 'annotationDataId' => $annotationDataId, 'contentVersion' => $contentVersion];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DictionaryAnnotationdata::class);
  }
  
  public function listLayersAnnotationData($volumeId, $layerId, $contentVersion, $optParams = [])
  {
    $params = ['volumeId' => $volumeId, 'layerId' => $layerId, 'contentVersion' => $contentVersion];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Annotationsdata::class);
  }
}


class_alias(LayersAnnotationData::class, 'Google_Service_Books_Resource_LayersAnnotationData');
