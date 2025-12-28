<?php


namespace Google\Service\DoubleClickBidManager;

class PathFilter extends \Google\Collection
{
  protected $collection_key = 'eventFilters';
  protected $eventFiltersType = EventFilter::class;
  protected $eventFiltersDataType = 'array';
  
  public $pathMatchPosition;

  
  public function setEventFilters($eventFilters)
  {
    $this->eventFilters = $eventFilters;
  }
  
  public function getEventFilters()
  {
    return $this->eventFilters;
  }
  
  public function setPathMatchPosition($pathMatchPosition)
  {
    $this->pathMatchPosition = $pathMatchPosition;
  }
  
  public function getPathMatchPosition()
  {
    return $this->pathMatchPosition;
  }
}


class_alias(PathFilter::class, 'Google_Service_DoubleClickBidManager_PathFilter');
