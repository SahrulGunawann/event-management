<?php


namespace Google\Service\Monitoring;

class DroppedLabels extends \Google\Model
{
  
  public $label;

  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
}


class_alias(DroppedLabels::class, 'Google_Service_Monitoring_DroppedLabels');
