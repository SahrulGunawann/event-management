<?php


namespace Google\Service\AnalyticsReporting;

class SegmentSequenceStep extends \Google\Collection
{
  protected $collection_key = 'orFiltersForSegment';
  
  public $matchType;
  protected $orFiltersForSegmentType = OrFiltersForSegment::class;
  protected $orFiltersForSegmentDataType = 'array';

  
  public function setMatchType($matchType)
  {
    $this->matchType = $matchType;
  }
  
  public function getMatchType()
  {
    return $this->matchType;
  }
  
  public function setOrFiltersForSegment($orFiltersForSegment)
  {
    $this->orFiltersForSegment = $orFiltersForSegment;
  }
  
  public function getOrFiltersForSegment()
  {
    return $this->orFiltersForSegment;
  }
}


class_alias(SegmentSequenceStep::class, 'Google_Service_AnalyticsReporting_SegmentSequenceStep');
