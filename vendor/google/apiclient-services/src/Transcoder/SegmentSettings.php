<?php


namespace Google\Service\Transcoder;

class SegmentSettings extends \Google\Model
{
  
  public $individualSegments;
  
  public $segmentDuration;

  
  public function setIndividualSegments($individualSegments)
  {
    $this->individualSegments = $individualSegments;
  }
  
  public function getIndividualSegments()
  {
    return $this->individualSegments;
  }
  
  public function setSegmentDuration($segmentDuration)
  {
    $this->segmentDuration = $segmentDuration;
  }
  
  public function getSegmentDuration()
  {
    return $this->segmentDuration;
  }
}


class_alias(SegmentSettings::class, 'Google_Service_Transcoder_SegmentSettings');
