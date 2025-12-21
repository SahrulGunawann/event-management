<?php


namespace Google\Service\BigtableAdmin;

class Intersection extends \Google\Collection
{
  protected $collection_key = 'rules';
  protected $rulesType = GcRule::class;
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


class_alias(Intersection::class, 'Google_Service_BigtableAdmin_Intersection');
