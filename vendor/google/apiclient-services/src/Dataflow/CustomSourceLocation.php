<?php


namespace Google\Service\Dataflow;

class CustomSourceLocation extends \Google\Model
{
  
  public $stateful;

  
  public function setStateful($stateful)
  {
    $this->stateful = $stateful;
  }
  
  public function getStateful()
  {
    return $this->stateful;
  }
}


class_alias(CustomSourceLocation::class, 'Google_Service_Dataflow_CustomSourceLocation');
