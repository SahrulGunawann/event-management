<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoParamSpecEntryConfig extends \Google\Model
{
  
  public const INPUT_DISPLAY_OPTION_DEFAULT = 'DEFAULT';
  
  public const INPUT_DISPLAY_OPTION_STRING_MULTI_LINE = 'STRING_MULTI_LINE';
  
  public const INPUT_DISPLAY_OPTION_NUMBER_SLIDER = 'NUMBER_SLIDER';
  
  public const INPUT_DISPLAY_OPTION_BOOLEAN_TOGGLE = 'BOOLEAN_TOGGLE';
  
  public const PARAMETER_NAME_OPTION_DEFAULT_NOT_PARAMETER_NAME = 'DEFAULT_NOT_PARAMETER_NAME';
  
  public const PARAMETER_NAME_OPTION_IS_PARAMETER_NAME = 'IS_PARAMETER_NAME';
  
  public const PARAMETER_NAME_OPTION_KEY_IS_PARAMETER_NAME = 'KEY_IS_PARAMETER_NAME';
  
  public const PARAMETER_NAME_OPTION_VALUE_IS_PARAMETER_NAME = 'VALUE_IS_PARAMETER_NAME';
  
  public $descriptivePhrase;
  
  public $helpText;
  
  public $hideDefaultValue;
  
  public $inputDisplayOption;
  
  public $isHidden;
  
  public $label;
  
  public $parameterNameOption;
  
  public $subSectionLabel;
  
  public $uiPlaceholderText;

  
  public function setDescriptivePhrase($descriptivePhrase)
  {
    $this->descriptivePhrase = $descriptivePhrase;
  }
  
  public function getDescriptivePhrase()
  {
    return $this->descriptivePhrase;
  }
  
  public function setHelpText($helpText)
  {
    $this->helpText = $helpText;
  }
  
  public function getHelpText()
  {
    return $this->helpText;
  }
  
  public function setHideDefaultValue($hideDefaultValue)
  {
    $this->hideDefaultValue = $hideDefaultValue;
  }
  
  public function getHideDefaultValue()
  {
    return $this->hideDefaultValue;
  }
  
  public function setInputDisplayOption($inputDisplayOption)
  {
    $this->inputDisplayOption = $inputDisplayOption;
  }
  
  public function getInputDisplayOption()
  {
    return $this->inputDisplayOption;
  }
  
  public function setIsHidden($isHidden)
  {
    $this->isHidden = $isHidden;
  }
  
  public function getIsHidden()
  {
    return $this->isHidden;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setParameterNameOption($parameterNameOption)
  {
    $this->parameterNameOption = $parameterNameOption;
  }
  
  public function getParameterNameOption()
  {
    return $this->parameterNameOption;
  }
  
  public function setSubSectionLabel($subSectionLabel)
  {
    $this->subSectionLabel = $subSectionLabel;
  }
  
  public function getSubSectionLabel()
  {
    return $this->subSectionLabel;
  }
  
  public function setUiPlaceholderText($uiPlaceholderText)
  {
    $this->uiPlaceholderText = $uiPlaceholderText;
  }
  
  public function getUiPlaceholderText()
  {
    return $this->uiPlaceholderText;
  }
}


class_alias(EnterpriseCrmEventbusProtoParamSpecEntryConfig::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoParamSpecEntryConfig');
