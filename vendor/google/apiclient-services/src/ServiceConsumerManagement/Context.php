<?php


namespace Google\Service\ServiceConsumerManagement;

class Context extends \Google\Collection
{
  protected $collection_key = 'rules';
  protected $rulesType = ContextRule::class;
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


class_alias(Context::class, 'Google_Service_ServiceConsumerManagement_Context');
