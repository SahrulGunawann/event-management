<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1ExplicitContentAnnotation extends \Google\Collection
{
  protected $collection_key = 'frames';
  protected $framesType = GoogleCloudVideointelligenceV1ExplicitContentFrame::class;
  protected $framesDataType = 'array';
  
  public $version;

  
  public function setFrames($frames)
  {
    $this->frames = $frames;
  }
  
  public function getFrames()
  {
    return $this->frames;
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


class_alias(GoogleCloudVideointelligenceV1ExplicitContentAnnotation::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1ExplicitContentAnnotation');
