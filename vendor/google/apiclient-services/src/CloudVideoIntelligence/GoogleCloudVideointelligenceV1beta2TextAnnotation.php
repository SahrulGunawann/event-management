<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1beta2TextAnnotation extends \Google\Collection
{
  protected $collection_key = 'segments';
  protected $segmentsType = GoogleCloudVideointelligenceV1beta2TextSegment::class;
  protected $segmentsDataType = 'array';
  
  public $text;
  
  public $version;

  
  public function setSegments($segments)
  {
    $this->segments = $segments;
  }
  
  public function getSegments()
  {
    return $this->segments;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudVideointelligenceV1beta2TextAnnotation::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1beta2TextAnnotation');
