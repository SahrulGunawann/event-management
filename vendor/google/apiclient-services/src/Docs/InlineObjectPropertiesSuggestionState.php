<?php


namespace Google\Service\Docs;

class InlineObjectPropertiesSuggestionState extends \Google\Model
{
  protected $embeddedObjectSuggestionStateType = EmbeddedObjectSuggestionState::class;
  protected $embeddedObjectSuggestionStateDataType = '';

  
  public function setEmbeddedObjectSuggestionState(EmbeddedObjectSuggestionState $embeddedObjectSuggestionState)
  {
    $this->embeddedObjectSuggestionState = $embeddedObjectSuggestionState;
  }
  
  public function getEmbeddedObjectSuggestionState()
  {
    return $this->embeddedObjectSuggestionState;
  }
}


class_alias(InlineObjectPropertiesSuggestionState::class, 'Google_Service_Docs_InlineObjectPropertiesSuggestionState');
