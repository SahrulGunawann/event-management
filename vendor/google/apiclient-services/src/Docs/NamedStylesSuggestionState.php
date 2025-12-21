<?php


namespace Google\Service\Docs;

class NamedStylesSuggestionState extends \Google\Collection
{
  protected $collection_key = 'stylesSuggestionStates';
  protected $stylesSuggestionStatesType = NamedStyleSuggestionState::class;
  protected $stylesSuggestionStatesDataType = 'array';

  
  public function setStylesSuggestionStates($stylesSuggestionStates)
  {
    $this->stylesSuggestionStates = $stylesSuggestionStates;
  }
  
  public function getStylesSuggestionStates()
  {
    return $this->stylesSuggestionStates;
  }
}


class_alias(NamedStylesSuggestionState::class, 'Google_Service_Docs_NamedStylesSuggestionState');
