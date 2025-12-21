<?php


namespace Google\Service\WorkloadManager;

class ListRulesResponse extends \Google\Collection
{
  protected $collection_key = 'rules';
  protected $invalidRulesWrapperType = InvalidRulesWrapper::class;
  protected $invalidRulesWrapperDataType = '';
  protected $rulesType = Rule::class;
  protected $rulesDataType = 'array';

  
  public function setInvalidRulesWrapper(InvalidRulesWrapper $invalidRulesWrapper)
  {
    $this->invalidRulesWrapper = $invalidRulesWrapper;
  }
  
  public function getInvalidRulesWrapper()
  {
    return $this->invalidRulesWrapper;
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


class_alias(ListRulesResponse::class, 'Google_Service_WorkloadManager_ListRulesResponse');
