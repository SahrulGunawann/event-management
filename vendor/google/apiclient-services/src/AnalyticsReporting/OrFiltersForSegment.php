<?php


namespace Google\Service\AnalyticsReporting;

class OrFiltersForSegment extends \Google\Collection
{
  protected $collection_key = 'segmentFilterClauses';
  protected $segmentFilterClausesType = SegmentFilterClause::class;
  protected $segmentFilterClausesDataType = 'array';

  
  public function setSegmentFilterClauses($segmentFilterClauses)
  {
    $this->segmentFilterClauses = $segmentFilterClauses;
  }
  
  public function getSegmentFilterClauses()
  {
    return $this->segmentFilterClauses;
  }
}


class_alias(OrFiltersForSegment::class, 'Google_Service_AnalyticsReporting_OrFiltersForSegment');
