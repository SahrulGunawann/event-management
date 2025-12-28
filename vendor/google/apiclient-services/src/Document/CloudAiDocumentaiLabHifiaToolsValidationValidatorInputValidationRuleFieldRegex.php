<?php


namespace Google\Service\Document;

class CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFieldRegex extends \Google\Model
{
  protected $fieldType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleField::class;
  protected $fieldDataType = '';
  
  public $pattern;

  
  public function setField(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleField $field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setPattern($pattern)
  {
    $this->pattern = $pattern;
  }
  
  public function getPattern()
  {
    return $this->pattern;
  }
}


class_alias(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFieldRegex::class, 'Google_Service_Document_CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFieldRegex');
