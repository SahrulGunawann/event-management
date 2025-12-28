<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedTextInput extends \Google\Model
{
  protected $autoCompleteActionType = AppsDynamiteSharedAction::class;
  protected $autoCompleteActionDataType = '';
  public $autoCompleteAction;
  
  public $hintText;
  protected $initialSuggestionsType = AppsDynamiteSharedSuggestions::class;
  protected $initialSuggestionsDataType = '';
  public $initialSuggestions;
  
  public $label;
  
  public $name;
  protected $onChangeActionType = AppsDynamiteSharedAction::class;
  protected $onChangeActionDataType = '';
  public $onChangeAction;
  
  public $type;
  
  public $value;

  
  public function setAutoCompleteAction(AppsDynamiteSharedAction $autoCompleteAction)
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
  
  public function setInitialSuggestions(AppsDynamiteSharedSuggestions $initialSuggestions)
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
  
  public function setOnChangeAction(AppsDynamiteSharedAction $onChangeAction)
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


class_alias(AppsDynamiteSharedTextInput::class, 'Google_Service_CloudSearch_AppsDynamiteSharedTextInput');
