<?php


namespace Google\Service\Container;

class VerticalPodAutoscaling extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(VerticalPodAutoscaling::class, 'Google_Service_Container_VerticalPodAutoscaling');
