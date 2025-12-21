<?php


namespace Google\Service\Docs;

class PositionedObjectPropertiesSuggestionState extends \Google\Model
{
  protected $embeddedObjectSuggestionStateType = EmbeddedObjectSuggestionState::class;
  protected $embeddedObjectSuggestionStateDataType = '';
  protected $positioningSuggestionStateType = PositionedObjectPositioningSuggestionState::class;
  protected $positioningSuggestionStateDataType = '';

  
  public function setEmbeddedObjectSuggestionState(EmbeddedObjectSuggestionState $embeddedObjectSuggestionState)
  {
    $this->embeddedObjectSuggestionState = $embeddedObjectSuggestionState;
  }
  
  public function getEmbeddedObjectSuggestionState()
  {
    return $this->embeddedObjectSuggestionState;
  }
  
  public function setPositioningSuggestionState(PositionedObjectPositioningSuggestionState $positioningSuggestionState)
  {
    $this->positioningSuggestionState = $positioningSuggestionState;
  }
  
  public function getPositioningSuggestionState()
  {
    return $this->positioningSuggestionState;
  }
}


class_alias(PositionedObjectPropertiesSuggestionState::class, 'Google_Service_Docs_PositionedObjectPropertiesSuggestionState');
