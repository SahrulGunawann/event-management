<?php


namespace Google\Service\Reports;

class Reason extends \Google\Model
{
  
  public $reasonType;

  
  public function setReasonType($reasonType)
  {
    $this->reasonType = $reasonType;
  }
  
  public function getReasonType()
  {
    return $this->reasonType;
  }
}


class_alias(Reason::class, 'Google_Service_Reports_Reason');
