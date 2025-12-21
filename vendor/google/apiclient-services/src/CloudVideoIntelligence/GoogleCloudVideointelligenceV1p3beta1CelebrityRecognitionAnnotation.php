<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p3beta1CelebrityRecognitionAnnotation extends \Google\Collection
{
  protected $collection_key = 'celebrityTracks';
  protected $celebrityTracksType = GoogleCloudVideointelligenceV1p3beta1CelebrityTrack::class;
  protected $celebrityTracksDataType = 'array';
  
  public $version;

  
  public function setCelebrityTracks($celebrityTracks)
  {
    $this->celebrityTracks = $celebrityTracks;
  }
  
  public function getCelebrityTracks()
  {
    return $this->celebrityTracks;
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


class_alias(GoogleCloudVideointelligenceV1p3beta1CelebrityRecognitionAnnotation::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p3beta1CelebrityRecognitionAnnotation');
