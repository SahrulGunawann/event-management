<?php


namespace Google\Service\Document;

class CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleChildAlignmentRule extends \Google\Collection
{
  protected $collection_key = 'childFields';
  protected $alignmentRuleType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleAlignmentRule::class;
  protected $alignmentRuleDataType = '';
  protected $childFieldsType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleField::class;
  protected $childFieldsDataType = 'array';
  protected $parentFieldType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleField::class;
  protected $parentFieldDataType = '';

  
  public function setAlignmentRule(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleAlignmentRule $alignmentRule)
  {
    $this->alignmentRule = $alignmentRule;
  }
  
  public function getAlignmentRule()
  {
    return $this->alignmentRule;
  }
  
  public function setChildFields($childFields)
  {
    $this->childFields = $childFields;
  }
  
  public function getChildFields()
  {
    return $this->childFields;
  }
  
  public function setParentField(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleField $parentField)
  {
    $this->parentField = $parentField;
  }
  
  public function getParentField()
  {
    return $this->parentField;
  }
}


class_alias(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleChildAlignmentRule::class, 'Google_Service_Document_CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleChildAlignmentRule');
