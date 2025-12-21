<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1TextInput extends \Google\Model
{
  
  public const TYPE_SINGLE_LINE = 'SINGLE_LINE';
  
  public const TYPE_MULTIPLE_LINE = 'MULTIPLE_LINE';
  protected $autoCompleteActionType = GoogleAppsCardV1Action::class;
  protected $autoCompleteActionDataType = '';
  
  public $hintText;
  protected $hostAppDataSourceType = HostAppDataSourceMarkup::class;
  protected $hostAppDataSourceDataType = '';
  protected $initialSuggestionsType = GoogleAppsCardV1Suggestions::class;
  protected $initialSuggestionsDataType = '';
  
  public $label;
  
  public $name;
  protected $onChangeActionType = GoogleAppsCardV1Action::class;
  protected $onChangeActionDataType = '';
  
  public $placeholderText;
  
  public $type;
  protected $validationType = GoogleAppsCardV1Validation::class;
  protected $validationDataType = '';
  
  public $value;

  
  public function setAutoCompleteAction(GoogleAppsCardV1Action $autoCompleteAction)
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
  
  public function setHostAppDataSource(HostAppDataSourceMarkup $hostAppDataSource)
  {
    $this->hostAppDataSource = $hostAppDataSource;
  }
  
  public function getHostAppDataSource()
  {
    return $this->hostAppDataSource;
  }
  
  public function setInitialSuggestions(GoogleAppsCardV1Suggestions $initialSuggestions)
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
  
  public function setOnChangeAction(GoogleAppsCardV1Action $onChangeAction)
  {
    $this->onChangeAction = $onChangeAction;
  }
  
  public function getOnChangeAction()
  {
    return $this->onChangeAction;
  }
  
  public function setPlaceholderText($placeholderText)
  {
    $this->placeholderText = $placeholderText;
  }
  
  public function getPlaceholderText()
  {
    return $this->placeholderText;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValidation(GoogleAppsCardV1Validation $validation)
  {
    $this->validation = $validation;
  }
  
  public function getValidation()
  {
    return $this->validation;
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


class_alias(GoogleAppsCardV1TextInput::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1TextInput');
