<?php


namespace Google\Service\Dfareporting;

class CreativeAssetSelection extends \Google\Collection
{
  protected $collection_key = 'rules';
  
  public $defaultAssetId;
  protected $rulesType = Rule::class;
  protected $rulesDataType = 'array';

  
  public function setDefaultAssetId($defaultAssetId)
  {
    $this->defaultAssetId = $defaultAssetId;
  }
  
  public function getDefaultAssetId()
  {
    return $this->defaultAssetId;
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


class_alias(CreativeAssetSelection::class, 'Google_Service_Dfareporting_CreativeAssetSelection');
