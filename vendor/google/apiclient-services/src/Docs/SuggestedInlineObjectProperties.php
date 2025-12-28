<?php


namespace Google\Service\Docs;

class SuggestedInlineObjectProperties extends \Google\Model
{
  protected $inlineObjectPropertiesType = InlineObjectProperties::class;
  protected $inlineObjectPropertiesDataType = '';
  protected $inlineObjectPropertiesSuggestionStateType = InlineObjectPropertiesSuggestionState::class;
  protected $inlineObjectPropertiesSuggestionStateDataType = '';

  
  public function setInlineObjectProperties(InlineObjectProperties $inlineObjectProperties)
  {
    $this->inlineObjectProperties = $inlineObjectProperties;
  }
  
  public function getInlineObjectProperties()
  {
    return $this->inlineObjectProperties;
  }
  
  public function setInlineObjectPropertiesSuggestionState(InlineObjectPropertiesSuggestionState $inlineObjectPropertiesSuggestionState)
  {
    $this->inlineObjectPropertiesSuggestionState = $inlineObjectPropertiesSuggestionState;
  }
  
  public function getInlineObjectPropertiesSuggestionState()
  {
    return $this->inlineObjectPropertiesSuggestionState;
  }
}


class_alias(SuggestedInlineObjectProperties::class, 'Google_Service_Docs_SuggestedInlineObjectProperties');
