<?php


namespace Google\Service\ServiceConsumerManagement;

class SystemParameters extends \Google\Collection
{
  protected $collection_key = 'rules';
  protected $rulesType = SystemParameterRule::class;
  protected $rulesDataType = 'array';

  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
}


class_alias(SystemParameters::class, 'Google_Service_ServiceConsumerManagement_SystemParameters');
