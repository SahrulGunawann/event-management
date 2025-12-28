<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p3beta1Word extends \Google\Collection
{
  protected $collection_key = 'symbols';
  protected $boundingBoxType = GoogleCloudVisionV1p3beta1BoundingPoly::class;
  protected $boundingBoxDataType = '';
  
  public $confidence;
  protected $propertyType = GoogleCloudVisionV1p3beta1TextAnnotationTextProperty::class;
  protected $propertyDataType = '';
  protected $symbolsType = GoogleCloudVisionV1p3beta1Symbol::class;
  protected $symbolsDataType = 'array';

  
  public function setBoundingBox(GoogleCloudVisionV1p3beta1BoundingPoly $boundingBox)
  {
    $this->boundingBox = $boundingBox;
  }
  
  public function getBoundingBox()
  {
    return $this->boundingBox;
  }
  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setProperty(GoogleCloudVisionV1p3beta1TextAnnotationTextProperty $property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
  
  public function setSymbols($symbols)
  {
    $this->symbols = $symbols;
  }
  
  public function getSymbols()
  {
    return $this->symbols;
  }
}


class_alias(GoogleCloudVisionV1p3beta1Word::class, 'Google_Service_Vision_GoogleCloudVisionV1p3beta1Word');
