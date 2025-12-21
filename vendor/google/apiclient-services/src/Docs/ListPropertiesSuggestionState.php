<?php


namespace Google\Service\Docs;

class ListPropertiesSuggestionState extends \Google\Collection
{
  protected $collection_key = 'nestingLevelsSuggestionStates';
  protected $nestingLevelsSuggestionStatesType = NestingLevelSuggestionState::class;
  protected $nestingLevelsSuggestionStatesDataType = 'array';

  
  public function setNestingLevelsSuggestionStates($nestingLevelsSuggestionStates)
  {
    $this->nestingLevelsSuggestionStates = $nestingLevelsSuggestionStates;
  }
  
  public function getNestingLevelsSuggestionStates()
  {
    return $this->nestingLevelsSuggestionStates;
  }
}


class_alias(ListPropertiesSuggestionState::class, 'Google_Service_Docs_ListPropertiesSuggestionState');
