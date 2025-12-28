<?php


namespace Google\Service\DisplayVideo;

class CampaignFlight extends \Google\Model
{
  protected $plannedDatesType = DateRange::class;
  protected $plannedDatesDataType = '';
  
  public $plannedSpendAmountMicros;

  
  public function setPlannedDates(DateRange $plannedDates)
  {
    $this->plannedDates = $plannedDates;
  }
  
  public function getPlannedDates()
  {
    return $this->plannedDates;
  }
  
  public function setPlannedSpendAmountMicros($plannedSpendAmountMicros)
  {
    $this->plannedSpendAmountMicros = $plannedSpendAmountMicros;
  }
  
  public function getPlannedSpendAmountMicros()
  {
    return $this->plannedSpendAmountMicros;
  }
}


class_alias(CampaignFlight::class, 'Google_Service_DisplayVideo_CampaignFlight');
