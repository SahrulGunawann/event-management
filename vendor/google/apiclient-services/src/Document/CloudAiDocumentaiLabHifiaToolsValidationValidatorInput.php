<?php


namespace Google\Service\Document;

class CloudAiDocumentaiLabHifiaToolsValidationValidatorInput extends \Google\Collection
{
  protected $collection_key = 'validationRules';
  protected $validationRulesType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRule::class;
  protected $validationRulesDataType = 'array';

  
  public function setValidationRules($validationRules)
  {
    $this->validationRules = $validationRules;
  }
  
  public function getValidationRules()
  {
    return $this->validationRules;
  }
}


class_alias(CloudAiDocumentaiLabHifiaToolsValidationValidatorInput::class, 'Google_Service_Document_CloudAiDocumentaiLabHifiaToolsValidationValidatorInput');
