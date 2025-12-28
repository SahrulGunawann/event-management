<?php


namespace Google\Service\Dataflow;

class FailedLocation extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(FailedLocation::class, 'Google_Service_Dataflow_FailedLocation');
