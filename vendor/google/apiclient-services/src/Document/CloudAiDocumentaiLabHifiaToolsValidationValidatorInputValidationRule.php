<?php


namespace Google\Service\Document;

class CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRule extends \Google\Model
{
  protected $childAlignmentRuleType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleChildAlignmentRule::class;
  protected $childAlignmentRuleDataType = '';
  
  public $description;
  protected $entityAlignmentRuleType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleEntityAlignmentRule::class;
  protected $entityAlignmentRuleDataType = '';
  protected $fieldOccurrencesType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFieldOccurrences::class;
  protected $fieldOccurrencesDataType = '';
  protected $fieldRegexType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFieldRegex::class;
  protected $fieldRegexDataType = '';
  protected $formValidationType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFormValidation::class;
  protected $formValidationDataType = '';
  
  public $name;
  
  public $ruleId;

  
  public function setChildAlignmentRule(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleChildAlignmentRule $childAlignmentRule)
  {
    $this->childAlignmentRule = $childAlignmentRule;
  }
  
  public function getChildAlignmentRule()
  {
    return $this->childAlignmentRule;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEntityAlignmentRule(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleEntityAlignmentRule $entityAlignmentRule)
  {
    $this->entityAlignmentRule = $entityAlignmentRule;
  }
  
  public function getEntityAlignmentRule()
  {
    return $this->entityAlignmentRule;
  }
  
  public function setFieldOccurrences(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFieldOccurrences $fieldOccurrences)
  {
    $this->fieldOccurrences = $fieldOccurrences;
  }
  
  public function getFieldOccurrences()
  {
    return $this->fieldOccurrences;
  }
  
  public function setFieldRegex(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFieldRegex $fieldRegex)
  {
    $this->fieldRegex = $fieldRegex;
  }
  
  public function getFieldRegex()
  {
    return $this->fieldRegex;
  }
  
  public function setFormValidation(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFormValidation $formValidation)
  {
    $this->formValidation = $formValidation;
  }
  
  public function getFormValidation()
  {
    return $this->formValidation;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRuleId($ruleId)
  {
    $this->ruleId = $ruleId;
  }
  
  public function getRuleId()
  {
    return $this->ruleId;
  }
}


class_alias(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRule::class, 'Google_Service_Document_CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRule');
