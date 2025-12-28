<?php


namespace Google\Service\NetAppFiles;

class ExportPolicy extends \Google\Collection
{
  protected $collection_key = 'rules';
  protected $rulesType = SimpleExportPolicyRule::class;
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


class_alias(ExportPolicy::class, 'Google_Service_NetAppFiles_ExportPolicy');
