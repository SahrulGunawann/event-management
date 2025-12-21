<?php


namespace Google\Service\Script;

class GoogleAppsScriptTypeFunctionSet extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = GoogleAppsScriptTypeFunction::class;
  protected $valuesDataType = 'array';

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleAppsScriptTypeFunctionSet::class, 'Google_Service_Script_GoogleAppsScriptTypeFunctionSet');
