<?php


namespace Google\Service\DoubleClickBidManager;

class DisjunctiveMatchStatement extends \Google\Collection
{
  protected $collection_key = 'eventFilters';
  protected $eventFiltersType = EventFilter::class;
  protected $eventFiltersDataType = 'array';

  
  public function setEventFilters($eventFilters)
  {
    $this->eventFilters = $eventFilters;
  }
  
  public function getEventFilters()
  {
    return $this->eventFilters;
  }
}


class_alias(DisjunctiveMatchStatement::class, 'Google_Service_DoubleClickBidManager_DisjunctiveMatchStatement');
