<?php


namespace Google\Service\Docs;

class SuggestedListProperties extends \Google\Model
{
  protected $listPropertiesType = ListProperties::class;
  protected $listPropertiesDataType = '';
  protected $listPropertiesSuggestionStateType = ListPropertiesSuggestionState::class;
  protected $listPropertiesSuggestionStateDataType = '';

  
  public function setListProperties(ListProperties $listProperties)
  {
    $this->listProperties = $listProperties;
  }
  
  public function getListProperties()
  {
    return $this->listProperties;
  }
  
  public function setListPropertiesSuggestionState(ListPropertiesSuggestionState $listPropertiesSuggestionState)
  {
    $this->listPropertiesSuggestionState = $listPropertiesSuggestionState;
  }
  
  public function getListPropertiesSuggestionState()
  {
    return $this->listPropertiesSuggestionState;
  }
}


class_alias(SuggestedListProperties::class, 'Google_Service_Docs_SuggestedListProperties');
