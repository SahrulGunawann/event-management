<?php


namespace Google\Service\Docs;

class SuggestedNamedStyles extends \Google\Model
{
  protected $namedStylesType = NamedStyles::class;
  protected $namedStylesDataType = '';
  protected $namedStylesSuggestionStateType = NamedStylesSuggestionState::class;
  protected $namedStylesSuggestionStateDataType = '';

  
  public function setNamedStyles(NamedStyles $namedStyles)
  {
    $this->namedStyles = $namedStyles;
  }
  
  public function getNamedStyles()
  {
    return $this->namedStyles;
  }
  
  public function setNamedStylesSuggestionState(NamedStylesSuggestionState $namedStylesSuggestionState)
  {
    $this->namedStylesSuggestionState = $namedStylesSuggestionState;
  }
  
  public function getNamedStylesSuggestionState()
  {
    return $this->namedStylesSuggestionState;
  }
}


class_alias(SuggestedNamedStyles::class, 'Google_Service_Docs_SuggestedNamedStyles');
