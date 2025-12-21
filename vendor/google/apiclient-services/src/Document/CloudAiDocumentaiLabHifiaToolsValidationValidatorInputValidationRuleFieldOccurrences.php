<?php


namespace Google\Service\Document;

class CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFieldOccurrences extends \Google\Model
{
  protected $fieldType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleField::class;
  protected $fieldDataType = '';
  
  public $maxOccurrences;
  
  public $minOccurrences;

  
  public function setField(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleField $field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setMaxOccurrences($maxOccurrences)
  {
    $this->maxOccurrences = $maxOccurrences;
  }
  
  public function getMaxOccurrences()
  {
    return $this->maxOccurrences;
  }
  
  public function setMinOccurrences($minOccurrences)
  {
    $this->minOccurrences = $minOccurrences;
  }
  
  public function getMinOccurrences()
  {
    return $this->minOccurrences;
  }
}


class_alias(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFieldOccurrences::class, 'Google_Service_Document_CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFieldOccurrences');
