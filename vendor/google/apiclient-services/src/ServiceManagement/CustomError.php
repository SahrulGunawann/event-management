<?php


namespace Google\Service\ServiceManagement;

class CustomError extends \Google\Collection
{
  protected $collection_key = 'types';
  protected $rulesType = CustomErrorRule::class;
  protected $rulesDataType = 'array';
  
  public $types;

  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
}


class_alias(CustomError::class, 'Google_Service_ServiceManagement_CustomError');
