<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1RuleSet extends \Google\Collection
{
  protected $collection_key = 'rules';
  
  public $description;
  
  public $name;
  protected $rulesType = GoogleCloudContentwarehouseV1Rule::class;
  protected $rulesDataType = 'array';
  
  public $source;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(GoogleCloudContentwarehouseV1RuleSet::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1RuleSet');
