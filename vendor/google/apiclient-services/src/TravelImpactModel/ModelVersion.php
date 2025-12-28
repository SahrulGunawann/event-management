<?php


namespace Google\Service\TravelImpactModel;

class ModelVersion extends \Google\Model
{
  
  public $dated;
  
  public $major;
  
  public $minor;
  
  public $patch;

  
  public function setDated($dated)
  {
    $this->dated = $dated;
  }
  
  public function getDated()
  {
    return $this->dated;
  }
  
  public function setMajor($major)
  {
    $this->major = $major;
  }
  
  public function getMajor()
  {
    return $this->major;
  }
  
  public function setMinor($minor)
  {
    $this->minor = $minor;
  }
  
  public function getMinor()
  {
    return $this->minor;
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


class_alias(ModelVersion::class, 'Google_Service_TravelImpactModel_ModelVersion');
