<?php


namespace Google\Service\DoubleClickBidManager;

class EventFilter extends \Google\Model
{
  protected $dimensionFilterType = PathQueryOptionsFilter::class;
  protected $dimensionFilterDataType = '';

  
  public function setDimensionFilter(PathQueryOptionsFilter $dimensionFilter)
  {
    $this->dimensionFilter = $dimensionFilter;
  }
  
  public function getDimensionFilter()
  {
    return $this->dimensionFilter;
  }
}


class_alias(EventFilter::class, 'Google_Service_DoubleClickBidManager_EventFilter');
