<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1GCSLocation extends \Google\Model
{
  
  public $bucket;
  
  public $generation;
  
  public $object;

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setGeneration($generation)
  {
    $this->generation = $generation;
  }
  
  public function getGeneration()
  {
    return $this->generation;
  }
  
  public function setObject($object)
  {
    $this->object = $object;
  }
  
  public function getObject()
  {
    return $this->object;
  }
}


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1GCSLocation::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1GCSLocation');
