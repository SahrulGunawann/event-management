<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p3beta1FaceDetectionAnnotation extends \Google\Collection
{
  protected $collection_key = 'tracks';
  
  public $thumbnail;
  protected $tracksType = GoogleCloudVideointelligenceV1p3beta1Track::class;
  protected $tracksDataType = 'array';
  
  public $version;

  
  public function setThumbnail($thumbnail)
  {
    $this->thumbnail = $thumbnail;
  }
  
  public function getThumbnail()
  {
    return $this->thumbnail;
  }
  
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


class_alias(GoogleCloudVideointelligenceV1p3beta1FaceDetectionAnnotation::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p3beta1FaceDetectionAnnotation');
