<?php


namespace Google\Service\AnalyticsReporting;

class SimpleSegment extends \Google\Collection
{
  protected $collection_key = 'orFiltersForSegment';
  protected $orFiltersForSegmentType = OrFiltersForSegment::class;
  protected $orFiltersForSegmentDataType = 'array';

  
  public function setOrFiltersForSegment($orFiltersForSegment)
  {
    $this->orFiltersForSegment = $orFiltersForSegment;
  }
  
  public function getOrFiltersForSegment()
  {
    return $this->orFiltersForSegment;
  }
}


class_alias(SimpleSegment::class, 'Google_Service_AnalyticsReporting_SimpleSegment');
