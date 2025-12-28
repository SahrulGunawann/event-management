<?php


namespace Google\Service\ServiceConsumerManagement;

class Backend extends \Google\Collection
{
  protected $collection_key = 'rules';
  protected $rulesType = BackendRule::class;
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


class_alias(Backend::class, 'Google_Service_ServiceConsumerManagement_Backend');
