<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1FaceSegment extends \Google\Model
{
  protected $segmentType = GoogleCloudVideointelligenceV1VideoSegment::class;
  protected $segmentDataType = '';

  
  public function setSegment(GoogleCloudVideointelligenceV1VideoSegment $segment)
  {
    $this->segment = $segment;
  }
  
  public function getSegment()
  {
    return $this->segment;
  }
}


class_alias(GoogleCloudVideointelligenceV1FaceSegment::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1FaceSegment');
