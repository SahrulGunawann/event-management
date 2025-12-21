<?php


namespace Google\Service\AnalyticsReporting;

class SegmentDefinition extends \Google\Collection
{
  protected $collection_key = 'segmentFilters';
  protected $segmentFiltersType = SegmentFilter::class;
  protected $segmentFiltersDataType = 'array';

  
  public function setSegmentFilters($segmentFilters)
  {
    $this->segmentFilters = $segmentFilters;
  }
  
  public function getSegmentFilters()
  {
    return $this->segmentFilters;
  }
}


class_alias(SegmentDefinition::class, 'Google_Service_AnalyticsReporting_SegmentDefinition');
