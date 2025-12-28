<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p2beta1CropHint extends \Google\Model
{
  protected $boundingPolyType = GoogleCloudVisionV1p2beta1BoundingPoly::class;
  protected $boundingPolyDataType = '';
  
  public $confidence;
  
  public $importanceFraction;

  
  public function setBoundingPoly(GoogleCloudVisionV1p2beta1BoundingPoly $boundingPoly)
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


class_alias(GoogleCloudVisionV1p2beta1CropHint::class, 'Google_Service_Vision_GoogleCloudVisionV1p2beta1CropHint');
