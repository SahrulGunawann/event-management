<?php


namespace Google\Service\AnalyticsReporting;

class Segment extends \Google\Model
{
  protected $dynamicSegmentType = DynamicSegment::class;
  protected $dynamicSegmentDataType = '';
  
  public $segmentId;

  
  public function setDynamicSegment(DynamicSegment $dynamicSegment)
  {
    $this->dynamicSegment = $dynamicSegment;
  }
  
  public function getDynamicSegment()
  {
    return $this->dynamicSegment;
  }
  
  public function setSegmentId($segmentId)
  {
    $this->segmentId = $segmentId;
  }
  
  public function getSegmentId()
  {
    return $this->segmentId;
  }
}


class_alias(Segment::class, 'Google_Service_AnalyticsReporting_Segment');
