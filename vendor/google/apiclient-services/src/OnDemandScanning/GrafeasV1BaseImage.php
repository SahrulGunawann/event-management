<?php


namespace Google\Service\OnDemandScanning;

class GrafeasV1BaseImage extends \Google\Model
{
  
  public $layerCount;
  
  public $name;
  
  public $repository;

  
  public function setLayerCount($layerCount)
  {
    $this->layerCount = $layerCount;
  }
  
  public function getLayerCount()
  {
    return $this->layerCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRepository($repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
  }
}


class_alias(GrafeasV1BaseImage::class, 'Google_Service_OnDemandScanning_GrafeasV1BaseImage');
