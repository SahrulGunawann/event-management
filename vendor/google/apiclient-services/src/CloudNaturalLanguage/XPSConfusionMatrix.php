<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSConfusionMatrix extends \Google\Collection
{
  protected $collection_key = 'sentimentLabel';
  
  public $annotationSpecIdToken;
  
  public $category;
  protected $rowType = XPSConfusionMatrixRow::class;
  protected $rowDataType = 'array';
  
  public $sentimentLabel;

  
  public function setAnnotationSpecIdToken($annotationSpecIdToken)
  {
    $this->annotationSpecIdToken = $annotationSpecIdToken;
  }
  
  public function getAnnotationSpecIdToken()
  {
    return $this->annotationSpecIdToken;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setRow($row)
  {
    $this->row = $row;
  }
  
  public function getRow()
  {
    return $this->row;
  }
  
  public function setSentimentLabel($sentimentLabel)
  {
    $this->sentimentLabel = $sentimentLabel;
  }
  
  public function getSentimentLabel()
  {
    return $this->sentimentLabel;
  }
}


class_alias(XPSConfusionMatrix::class, 'Google_Service_CloudNaturalLanguage_XPSConfusionMatrix');
