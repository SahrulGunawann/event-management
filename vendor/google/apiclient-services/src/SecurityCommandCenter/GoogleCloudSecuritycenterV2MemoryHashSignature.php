<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2MemoryHashSignature extends \Google\Collection
{
  protected $collection_key = 'detections';
  
  public $binaryFamily;
  protected $detectionsType = GoogleCloudSecuritycenterV2Detection::class;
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


class_alias(GoogleCloudSecuritycenterV2MemoryHashSignature::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2MemoryHashSignature');
