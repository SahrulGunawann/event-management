<?php


namespace Google\Service\Container;

class RangeInfo extends \Google\Model
{
  
  public $rangeName;
  
  public $utilization;

  
  public function setRangeName($rangeName)
  {
    $this->rangeName = $rangeName;
  }
  
  public function getRangeName()
  {
    return $this->rangeName;
  }
  public function setUtilization($utilization)
  {
    $this->utilization = $utilization;
  }
  public function getUtilization()
  {
    return $this->utilization;
  }
}


class_alias(RangeInfo::class, 'Google_Service_Container_RangeInfo');
