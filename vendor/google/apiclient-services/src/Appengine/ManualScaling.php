<?php


namespace Google\Service\Appengine;

class ManualScaling extends \Google\Model
{
  
  public $instances;

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
}


class_alias(ManualScaling::class, 'Google_Service_Appengine_ManualScaling');
