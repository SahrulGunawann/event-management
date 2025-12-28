<?php


namespace Google\Service\Networkconnectivity;

class StateTimeline extends \Google\Collection
{
  protected $collection_key = 'states';
  protected $statesType = StateMetadata::class;
  protected $statesDataType = 'array';

  
  public function setStates($states)
  {
    $this->states = $states;
  }
  
  public function getStates()
  {
    return $this->states;
  }
}


class_alias(StateTimeline::class, 'Google_Service_Networkconnectivity_StateTimeline');
