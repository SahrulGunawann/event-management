<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p3beta1EntityAnnotation extends \Google\Collection
{
  protected $collection_key = 'properties';
  protected $boundingPolyType = GoogleCloudVisionV1p3beta1BoundingPoly::class;
  protected $boundingPolyDataType = '';
  
  public $confidence;
  
  public $description;
  
  public $locale;
  protected $locationsType = GoogleCloudVisionV1p3beta1LocationInfo::class;
  protected $locationsDataType = 'array';
  
  public $mid;
  protected $propertiesType = GoogleCloudVisionV1p3beta1Property::class;
  protected $propertiesDataType = 'array';
  
  public $score;
  
  public $topicality;

  
  public function setBoundingPoly(GoogleCloudVisionV1p3beta1BoundingPoly $boundingPoly)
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
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLocale($locale)
  {
    $this->locale = $locale;
  }
  
  public function getLocale()
  {
    return $this->locale;
  }
  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setMid($mid)
  {
    $this->mid = $mid;
  }
  
  public function getMid()
  {
    return $this->mid;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
  
  public function setTopicality($topicality)
  {
    $this->topicality = $topicality;
  }
  
  public function getTopicality()
  {
    return $this->topicality;
  }
}


class_alias(GoogleCloudVisionV1p3beta1EntityAnnotation::class, 'Google_Service_Vision_GoogleCloudVisionV1p3beta1EntityAnnotation');
