<?php


namespace Google\Service\Docs;

class SuggestedPositionedObjectProperties extends \Google\Model
{
  protected $positionedObjectPropertiesType = PositionedObjectProperties::class;
  protected $positionedObjectPropertiesDataType = '';
  protected $positionedObjectPropertiesSuggestionStateType = PositionedObjectPropertiesSuggestionState::class;
  protected $positionedObjectPropertiesSuggestionStateDataType = '';

  
  public function setPositionedObjectProperties(PositionedObjectProperties $positionedObjectProperties)
  {
    $this->positionedObjectProperties = $positionedObjectProperties;
  }
  
  public function getPositionedObjectProperties()
  {
    return $this->positionedObjectProperties;
  }
  
  public function setPositionedObjectPropertiesSuggestionState(PositionedObjectPropertiesSuggestionState $positionedObjectPropertiesSuggestionState)
  {
    $this->positionedObjectPropertiesSuggestionState = $positionedObjectPropertiesSuggestionState;
  }
  
  public function getPositionedObjectPropertiesSuggestionState()
  {
    return $this->positionedObjectPropertiesSuggestionState;
  }
}


class_alias(SuggestedPositionedObjectProperties::class, 'Google_Service_Docs_SuggestedPositionedObjectProperties');
