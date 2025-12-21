<?php


namespace Google\Service\Vision;

class Symbol extends \Google\Model
{
  protected $boundingBoxType = BoundingPoly::class;
  protected $boundingBoxDataType = '';
  
  public $confidence;
  protected $propertyType = TextProperty::class;
  protected $propertyDataType = '';
  
  public $text;

  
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
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(Symbol::class, 'Google_Service_Vision_Symbol');
