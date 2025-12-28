<?php


namespace Google\Service\Vision;

class Paragraph extends \Google\Collection
{
  protected $collection_key = 'words';
  protected $boundingBoxType = BoundingPoly::class;
  protected $boundingBoxDataType = '';
  
  public $confidence;
  protected $propertyType = TextProperty::class;
  protected $propertyDataType = '';
  protected $wordsType = Word::class;
  protected $wordsDataType = 'array';

  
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
  
  public function setWords($words)
  {
    $this->words = $words;
  }
  
  public function getWords()
  {
    return $this->words;
  }
}


class_alias(Paragraph::class, 'Google_Service_Vision_Paragraph');
