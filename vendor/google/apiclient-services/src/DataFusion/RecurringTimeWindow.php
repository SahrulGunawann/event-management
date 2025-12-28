<?php


namespace Google\Service\DataFusion;

class RecurringTimeWindow extends \Google\Model
{
  
  public $recurrence;
  protected $windowType = TimeWindow::class;
  protected $windowDataType = '';

  
  public function setRecurrence($recurrence)
  {
    $this->recurrence = $recurrence;
  }
  
  public function getRecurrence()
  {
    return $this->recurrence;
  }
  
  public function setWindow(TimeWindow $window)
  {
    $this->window = $window;
  }
  
  public function getWindow()
  {
    return $this->window;
  }
}


class_alias(RecurringTimeWindow::class, 'Google_Service_DataFusion_RecurringTimeWindow');
