<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageTextInput extends \Google\Model
{
  protected $autoCompleteActionType = AppsDynamiteStorageAction::class;
  protected $autoCompleteActionDataType = '';
  
  public $hintText;
  protected $initialSuggestionsType = AppsDynamiteStorageSuggestions::class;
  protected $initialSuggestionsDataType = '';
  
  public $label;
  
  public $name;
  protected $onChangeActionType = AppsDynamiteStorageAction::class;
  protected $onChangeActionDataType = '';
  
  public $type;
  
  public $value;

  
  public function setAutoCompleteAction(AppsDynamiteStorageAction $autoCompleteAction)
  {
    $this->autoCompleteAction = $autoCompleteAction;
  }
  
  public function getAutoCompleteAction()
  {
    return $this->autoCompleteAction;
  }
  
  public function setHintText($hintText)
  {
    $this->hintText = $hintText;
  }
  
  public function getHintText()
  {
    return $this->hintText;
  }
  
  public function setInitialSuggestions(AppsDynamiteStorageSuggestions $initialSuggestions)
  {
    $this->initialSuggestions = $initialSuggestions;
  }
  
  public function getInitialSuggestions()
  {
    return $this->initialSuggestions;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOnChangeAction(AppsDynamiteStorageAction $onChangeAction)
  {
    $this->onChangeAction = $onChangeAction;
  }
  
  public function getOnChangeAction()
  {
    return $this->onChangeAction;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(AppsDynamiteStorageTextInput::class, 'Google_Service_CloudSearch_AppsDynamiteStorageTextInput');
