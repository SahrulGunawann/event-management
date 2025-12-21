<?php


namespace Google\Service\ContainerAnalysis;

class ImageOccurrence extends \Google\Collection
{
  protected $collection_key = 'layerInfo';
  
  public $baseResourceUrl;
  
  public $distance;
  protected $fingerprintType = Fingerprint::class;
  protected $fingerprintDataType = '';
  protected $layerInfoType = Layer::class;
  protected $layerInfoDataType = 'array';

  
  public function setBaseResourceUrl($baseResourceUrl)
  {
    $this->baseResourceUrl = $baseResourceUrl;
  }
  
  public function getBaseResourceUrl()
  {
    return $this->baseResourceUrl;
  }
  
  public function setDistance($distance)
  {
    $this->distance = $distance;
  }
  
  public function getDistance()
  {
    return $this->distance;
  }
  
  public function setFingerprint(Fingerprint $fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setLayerInfo($layerInfo)
  {
    $this->layerInfo = $layerInfo;
  }
  
  public function getLayerInfo()
  {
    return $this->layerInfo;
  }
}


class_alias(ImageOccurrence::class, 'Google_Service_ContainerAnalysis_ImageOccurrence');
