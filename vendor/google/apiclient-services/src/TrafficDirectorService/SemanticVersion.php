<?php


namespace Google\Service\TrafficDirectorService;

class SemanticVersion extends \Google\Model
{
  
  public $majorNumber;
  
  public $minorNumber;
  
  public $patch;

  
  public function setMajorNumber($majorNumber)
  {
    $this->majorNumber = $majorNumber;
  }
  
  public function getMajorNumber()
  {
    return $this->majorNumber;
  }
  
  public function setMinorNumber($minorNumber)
  {
    $this->minorNumber = $minorNumber;
  }
  
  public function getMinorNumber()
  {
    return $this->minorNumber;
  }
  
  public function setPatch($patch)
  {
    $this->patch = $patch;
  }
  
  public function getPatch()
  {
    return $this->patch;
  }
}


class_alias(SemanticVersion::class, 'Google_Service_TrafficDirectorService_SemanticVersion');
