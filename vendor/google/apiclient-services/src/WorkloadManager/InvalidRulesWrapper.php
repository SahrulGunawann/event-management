<?php


namespace Google\Service\WorkloadManager;

class InvalidRulesWrapper extends \Google\Collection
{
  protected $collection_key = 'invalidRules';
  protected $invalidRulesType = InvalidRule::class;
  protected $invalidRulesDataType = 'array';

  
  public function setInvalidRules($invalidRules)
  {
    $this->invalidRules = $invalidRules;
  }
  
  public function getInvalidRules()
  {
    return $this->invalidRules;
  }
}


class_alias(InvalidRulesWrapper::class, 'Google_Service_WorkloadManager_InvalidRulesWrapper');
