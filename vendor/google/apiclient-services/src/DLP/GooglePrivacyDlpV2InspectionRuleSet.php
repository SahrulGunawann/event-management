<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InspectionRuleSet extends \Google\Collection
{
  protected $collection_key = 'rules';
  protected $infoTypesType = GooglePrivacyDlpV2InfoType::class;
  protected $infoTypesDataType = 'array';
  protected $rulesType = GooglePrivacyDlpV2InspectionRule::class;
  protected $rulesDataType = 'array';

  
  public function setInfoTypes($infoTypes)
  {
    $this->infoTypes = $infoTypes;
  }
  
  public function getInfoTypes()
  {
    return $this->infoTypes;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
}


class_alias(GooglePrivacyDlpV2InspectionRuleSet::class, 'Google_Service_DLP_GooglePrivacyDlpV2InspectionRuleSet');
