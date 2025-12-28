<?php


namespace Google\Service\AnalyticsReporting;

class SequenceSegment extends \Google\Collection
{
  protected $collection_key = 'segmentSequenceSteps';
  
  public $firstStepShouldMatchFirstHit;
  protected $segmentSequenceStepsType = SegmentSequenceStep::class;
  protected $segmentSequenceStepsDataType = 'array';

  
  public function setFirstStepShouldMatchFirstHit($firstStepShouldMatchFirstHit)
  {
    $this->firstStepShouldMatchFirstHit = $firstStepShouldMatchFirstHit;
  }
  
  public function getFirstStepShouldMatchFirstHit()
  {
    return $this->firstStepShouldMatchFirstHit;
  }
  
  public function setSegmentSequenceSteps($segmentSequenceSteps)
  {
    $this->segmentSequenceSteps = $segmentSequenceSteps;
  }
  
  public function getSegmentSequenceSteps()
  {
    return $this->segmentSequenceSteps;
  }
}


class_alias(SequenceSegment::class, 'Google_Service_AnalyticsReporting_SequenceSegment');
