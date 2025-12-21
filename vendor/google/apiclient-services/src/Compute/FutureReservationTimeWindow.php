<?php


namespace Google\Service\Compute;

class FutureReservationTimeWindow extends \Google\Model
{
  protected $durationType = Duration::class;
  protected $durationDataType = '';
  
  public $endTime;
  
  public $startTime;

  
  public function setDuration(Duration $duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(FutureReservationTimeWindow::class, 'Google_Service_Compute_FutureReservationTimeWindow');
