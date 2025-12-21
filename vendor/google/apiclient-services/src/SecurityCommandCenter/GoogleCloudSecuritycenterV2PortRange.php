<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2PortRange extends \Google\Model
{
  
  public $max;
  
  public $min;

  
  public function setMax($max)
  {
    $this->max = $max;
  }
  
  public function getMax()
  {
    return $this->max;
  }
  
  public function setMin($min)
  {
    $this->min = $min;
  }
  
  public function getMin()
  {
    return $this->min;
  }
}


class_alias(GoogleCloudSecuritycenterV2PortRange::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2PortRange');
