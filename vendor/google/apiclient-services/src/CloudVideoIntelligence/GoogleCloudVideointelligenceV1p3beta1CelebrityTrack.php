<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p3beta1CelebrityTrack extends \Google\Collection
{
  protected $collection_key = 'celebrities';
  protected $celebritiesType = GoogleCloudVideointelligenceV1p3beta1RecognizedCelebrity::class;
  protected $celebritiesDataType = 'array';
  protected $faceTrackType = GoogleCloudVideointelligenceV1p3beta1Track::class;
  protected $faceTrackDataType = '';

  
  public function setCelebrities($celebrities)
  {
    $this->celebrities = $celebrities;
  }
  
  public function getCelebrities()
  {
    return $this->celebrities;
  }
  
  public function setFaceTrack(GoogleCloudVideointelligenceV1p3beta1Track $faceTrack)
  {
    $this->faceTrack = $faceTrack;
  }
  
  public function getFaceTrack()
  {
    return $this->faceTrack;
  }
}


class_alias(GoogleCloudVideointelligenceV1p3beta1CelebrityTrack::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p3beta1CelebrityTrack');
