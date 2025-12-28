<?php


namespace Google\Service\SecurityCommandCenter;

class MemoryHashSignature extends \Google\Collection
{
  protected $collection_key = 'detections';
  
  public $binaryFamily;
  protected $detectionsType = Detection::class;
  protected $detectionsDataType = 'array';

  
  public function setBinaryFamily($binaryFamily)
  {
    $this->binaryFamily = $binaryFamily;
  }
  
  public function getBinaryFamily()
  {
    return $this->binaryFamily;
  }
  
  public function setDetections($detections)
  {
    $this->detections = $detections;
  }
  
  public function getDetections()
  {
    return $this->detections;
  }
}


class_alias(MemoryHashSignature::class, 'Google_Service_SecurityCommandCenter_MemoryHashSignature');
