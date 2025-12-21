<?php


namespace Google\Service\ContainerAnalysis;

class Fingerprint extends \Google\Collection
{
  protected $collection_key = 'v2Blob';
  
  public $v1Name;
  
  public $v2Blob;
  
  public $v2Name;

  
  public function setV1Name($v1Name)
  {
    $this->v1Name = $v1Name;
  }
  
  public function getV1Name()
  {
    return $this->v1Name;
  }
  
  public function setV2Blob($v2Blob)
  {
    $this->v2Blob = $v2Blob;
  }
  
  public function getV2Blob()
  {
    return $this->v2Blob;
  }
  
  public function setV2Name($v2Name)
  {
    $this->v2Name = $v2Name;
  }
  
  public function getV2Name()
  {
    return $this->v2Name;
  }
}


class_alias(Fingerprint::class, 'Google_Service_ContainerAnalysis_Fingerprint');
