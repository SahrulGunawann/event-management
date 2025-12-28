<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p2beta1PersonDetectionAnnotation extends \Google\Collection
{
  protected $collection_key = 'tracks';
  protected $tracksType = GoogleCloudVideointelligenceV1p2beta1Track::class;
  protected $tracksDataType = 'array';
  
  public $version;

  
  public function setTracks($tracks)
  {
    $this->tracks = $tracks;
  }
  
  public function getTracks()
  {
    return $this->tracks;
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


class_alias(GoogleCloudVideointelligenceV1p2beta1PersonDetectionAnnotation::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p2beta1PersonDetectionAnnotation');
