<?php


namespace Google\Service\Datastream;

class RuleSet extends \Google\Collection
{
  protected $collection_key = 'customizationRules';
  protected $customizationRulesType = CustomizationRule::class;
  protected $customizationRulesDataType = 'array';
  protected $objectFilterType = ObjectFilter::class;
  protected $objectFilterDataType = '';

  
  public function setCustomizationRules($customizationRules)
  {
    $this->customizationRules = $customizationRules;
  }
  
  public function getCustomizationRules()
  {
    return $this->customizationRules;
  }
  
  public function setObjectFilter(ObjectFilter $objectFilter)
  {
    $this->objectFilter = $objectFilter;
  }
  
  public function getObjectFilter()
  {
    return $this->objectFilter;
  }
}


class_alias(RuleSet::class, 'Google_Service_Datastream_RuleSet');
