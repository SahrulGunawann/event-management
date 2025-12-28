<?php


namespace Google\Service\CCAIPlatform;

class Critical extends \Google\Collection
{
  protected $collection_key = 'peakHours';
  protected $peakHoursType = WeeklySchedule::class;
  protected $peakHoursDataType = 'array';

  
  public function setPeakHours($peakHours)
  {
    $this->peakHours = $peakHours;
  }
  
  public function getPeakHours()
  {
    return $this->peakHours;
  }
}


class_alias(Critical::class, 'Google_Service_CCAIPlatform_Critical');
