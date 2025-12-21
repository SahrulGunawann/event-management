<?php


namespace Google\Service\Books;

class VolumeLayerInfo extends \Google\Collection
{
  protected $collection_key = 'layers';
  protected $layersType = VolumeLayerInfoLayers::class;
  protected $layersDataType = 'array';

  
  public function setLayers($layers)
  {
    $this->layers = $layers;
  }
  
  public function getLayers()
  {
    return $this->layers;
  }
}


class_alias(VolumeLayerInfo::class, 'Google_Service_Books_VolumeLayerInfo');
