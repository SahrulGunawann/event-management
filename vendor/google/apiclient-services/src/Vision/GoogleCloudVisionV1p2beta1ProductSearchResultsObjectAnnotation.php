<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p2beta1ProductSearchResultsObjectAnnotation extends \Google\Model
{
  
  public $languageCode;
  
  public $mid;
  
  public $name;
  
  public $score;

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setMid($mid)
  {
    $this->mid = $mid;
  }
  
  public function getMid()
  {
    return $this->mid;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudVisionV1p2beta1ProductSearchResultsObjectAnnotation::class, 'Google_Service_Vision_GoogleCloudVisionV1p2beta1ProductSearchResultsObjectAnnotation');
