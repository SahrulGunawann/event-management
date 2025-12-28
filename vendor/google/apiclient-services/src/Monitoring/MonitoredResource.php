<?php


namespace Google\Service\Monitoring;

class MonitoredResource extends \Google\Model
{
  
  public $labels;
  
  public $type;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(MonitoredResource::class, 'Google_Service_Monitoring_MonitoredResource');
