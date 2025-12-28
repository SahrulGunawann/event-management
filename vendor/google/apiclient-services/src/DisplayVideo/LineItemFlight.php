<?php


namespace Google\Service\DisplayVideo;

class LineItemFlight extends \Google\Model
{
  
  public const FLIGHT_DATE_TYPE_LINE_ITEM_FLIGHT_DATE_TYPE_UNSPECIFIED = 'LINE_ITEM_FLIGHT_DATE_TYPE_UNSPECIFIED';
  
  public const FLIGHT_DATE_TYPE_LINE_ITEM_FLIGHT_DATE_TYPE_INHERITED = 'LINE_ITEM_FLIGHT_DATE_TYPE_INHERITED';
  
  public const FLIGHT_DATE_TYPE_LINE_ITEM_FLIGHT_DATE_TYPE_CUSTOM = 'LINE_ITEM_FLIGHT_DATE_TYPE_CUSTOM';
  protected $dateRangeType = DateRange::class;
  protected $dateRangeDataType = '';
  
  public $flightDateType;

  
  public function setDateRange(DateRange $dateRange)
  {
    $this->dateRange = $dateRange;
  }
  
  public function getDateRange()
  {
    return $this->dateRange;
  }
  
  public function setFlightDateType($flightDateType)
  {
    $this->flightDateType = $flightDateType;
  }
  
  public function getFlightDateType()
  {
    return $this->flightDateType;
  }
}


class_alias(LineItemFlight::class, 'Google_Service_DisplayVideo_LineItemFlight');
