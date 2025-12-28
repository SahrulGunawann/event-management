<?php


namespace Google\Service\Dfareporting;

class DynamicRules extends \Google\Collection
{
  
  public const ROTATION_TYPE_ROTATION_TYPE_UNKNOWN = 'ROTATION_TYPE_UNKNOWN';
  
  public const ROTATION_TYPE_RANDOM = 'RANDOM';
  
  public const ROTATION_TYPE_OPTIMIZED = 'OPTIMIZED';
  
  public const ROTATION_TYPE_WEIGHTED = 'WEIGHTED';
  
  public const RULE_TYPE_RULE_SET_TYPE_UNKNOWN = 'RULE_SET_TYPE_UNKNOWN';
  
  public const RULE_TYPE_OPEN = 'OPEN';
  
  public const RULE_TYPE_AUTO = 'AUTO';
  
  public const RULE_TYPE_CUSTOM = 'CUSTOM';
  
  public const RULE_TYPE_PROXIMITY_TARGETING = 'PROXIMITY_TARGETING';
  protected $collection_key = 'remarketingValueAttributes';
  
  public $autoTargetedFieldIds;
  protected $customRulesType = CustomRule::class;
  protected $customRulesDataType = 'array';
  protected $customValueFieldsType = CustomValueField::class;
  protected $customValueFieldsDataType = 'array';
  protected $proximityFilterType = ProximityFilter::class;
  protected $proximityFilterDataType = '';
  protected $remarketingValueAttributesType = RemarketingValueAttribute::class;
  protected $remarketingValueAttributesDataType = 'array';
  
  public $rotationType;
  
  public $ruleType;
  
  public $weightFieldId;

  
  public function setAutoTargetedFieldIds($autoTargetedFieldIds)
  {
    $this->autoTargetedFieldIds = $autoTargetedFieldIds;
  }
  
  public function getAutoTargetedFieldIds()
  {
    return $this->autoTargetedFieldIds;
  }
  
  public function setCustomRules($customRules)
  {
    $this->customRules = $customRules;
  }
  
  public function getCustomRules()
  {
    return $this->customRules;
  }
  
  public function setCustomValueFields($customValueFields)
  {
    $this->customValueFields = $customValueFields;
  }
  
  public function getCustomValueFields()
  {
    return $this->customValueFields;
  }
  
  public function setProximityFilter(ProximityFilter $proximityFilter)
  {
    $this->proximityFilter = $proximityFilter;
  }
  
  public function getProximityFilter()
  {
    return $this->proximityFilter;
  }
  
  public function setRemarketingValueAttributes($remarketingValueAttributes)
  {
    $this->remarketingValueAttributes = $remarketingValueAttributes;
  }
  
  public function getRemarketingValueAttributes()
  {
    return $this->remarketingValueAttributes;
  }
  
  public function setRotationType($rotationType)
  {
    $this->rotationType = $rotationType;
  }
  
  public function getRotationType()
  {
    return $this->rotationType;
  }
  
  public function setRuleType($ruleType)
  {
    $this->ruleType = $ruleType;
  }
  
  public function getRuleType()
  {
    return $this->ruleType;
  }
  
  public function setWeightFieldId($weightFieldId)
  {
    $this->weightFieldId = $weightFieldId;
  }
  
  public function getWeightFieldId()
  {
    return $this->weightFieldId;
  }
}


class_alias(DynamicRules::class, 'Google_Service_Dfareporting_DynamicRules');
