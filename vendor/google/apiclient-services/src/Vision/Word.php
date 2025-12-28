<?php


namespace Google\Service\Vision;

class Word extends \Google\Collection
{
  protected $collection_key = 'symbols';
  protected $boundingBoxType = BoundingPoly::class;
  protected $boundingBoxDataType = '';
  
  public $confidence;
  protected $propertyType = TextProperty::class;
  protected $propertyDataType = '';
  protected $symbolsType = Symbol::class;
  protected $symbolsDataType = 'array';

  
  public function setBoundingBox(BoundingPoly $boundingBox)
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
  
  public function setProperty(TextProperty $property)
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


class_alias(Word::class, 'Google_Service_Vision_Word');
