<?php


namespace Google\Service\ContainerAnalysis;

class Digest extends \Google\Model
{
  
  public $algo;
  
  public $digestBytes;

  
  public function setAlgo($algo)
  {
    $this->algo = $algo;
  }
  
  public function getAlgo()
  {
    return $this->algo;
  }
  
  public function setDigestBytes($digestBytes)
  {
    $this->digestBytes = $digestBytes;
  }
  
  public function getDigestBytes()
  {
    return $this->digestBytes;
  }
}


class_alias(Digest::class, 'Google_Service_ContainerAnalysis_Digest');
