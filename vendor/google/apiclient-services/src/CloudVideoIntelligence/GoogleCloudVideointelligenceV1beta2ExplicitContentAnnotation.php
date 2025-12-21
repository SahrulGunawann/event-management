<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1beta2ExplicitContentAnnotation extends \Google\Collection
{
  protected $collection_key = 'frames';
  protected $framesType = GoogleCloudVideointelligenceV1beta2ExplicitContentFrame::class;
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


class_alias(GoogleCloudVideointelligenceV1beta2ExplicitContentAnnotation::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1beta2ExplicitContentAnnotation');
