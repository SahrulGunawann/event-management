<?php


namespace Google\Service\Container;

class HorizontalPodAutoscaling extends \Google\Model
{
  
  public $disabled;

  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
}


class_alias(HorizontalPodAutoscaling::class, 'Google_Service_Container_HorizontalPodAutoscaling');
