<?php


namespace Google\Service\AnalyticsReporting;

class SegmentFilter extends \Google\Model
{
  
  public $not;
  protected $sequenceSegmentType = SequenceSegment::class;
  protected $sequenceSegmentDataType = '';
  protected $simpleSegmentType = SimpleSegment::class;
  protected $simpleSegmentDataType = '';

  
  public function setNot($not)
  {
    $this->not = $not;
  }
  
  public function getNot()
  {
    return $this->not;
  }
  
  public function setSequenceSegment(SequenceSegment $sequenceSegment)
  {
    $this->sequenceSegment = $sequenceSegment;
  }
  
  public function getSequenceSegment()
  {
    return $this->sequenceSegment;
  }
  
  public function setSimpleSegment(SimpleSegment $simpleSegment)
  {
    $this->simpleSegment = $simpleSegment;
  }
  
  public function getSimpleSegment()
  {
    return $this->simpleSegment;
  }
}


class_alias(SegmentFilter::class, 'Google_Service_AnalyticsReporting_SegmentFilter');
