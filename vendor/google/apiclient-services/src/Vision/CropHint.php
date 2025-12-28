<?php


namespace Google\Service\Vision;

class CropHint extends \Google\Model
{
  protected $boundingPolyType = BoundingPoly::class;
  protected $boundingPolyDataType = '';
  
  public $confidence;
  
  public $importanceFraction;

  
  public function setBoundingPoly(BoundingPoly $boundingPoly)
  {
    $this->boundingPoly = $boundingPoly;
  }
  
  public function getBoundingPoly()
  {
    return $this->boundingPoly;
  }
  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setImportanceFraction($importanceFraction)
  {
    $this->importanceFraction = $importanceFraction;
  }
  
  public function getImportanceFraction()
  {
    return $this->importanceFraction;
  }
}


class_alias(CropHint::class, 'Google_Service_Vision_CropHint');
