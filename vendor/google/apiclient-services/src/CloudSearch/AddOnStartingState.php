<?php


namespace Google\Service\CloudSearch;

class AddOnStartingState extends \Google\Model
{
  protected $addOnFrameStartingStatesType = AddOnFrameStartingState::class;
  protected $addOnFrameStartingStatesDataType = 'map';

  
  public function setAddOnFrameStartingStates($addOnFrameStartingStates)
  {
    $this->addOnFrameStartingStates = $addOnFrameStartingStates;
  }
  
  public function getAddOnFrameStartingStates()
  {
    return $this->addOnFrameStartingStates;
  }
}


class_alias(AddOnStartingState::class, 'Google_Service_CloudSearch_AddOnStartingState');
