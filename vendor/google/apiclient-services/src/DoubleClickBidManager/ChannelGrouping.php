<?php


namespace Google\Service\DoubleClickBidManager;

class ChannelGrouping extends \Google\Collection
{
  protected $collection_key = 'rules';
  
  public $fallbackName;
  
  public $name;
  protected $rulesType = Rule::class;
  protected $rulesDataType = 'array';

  
  public function setFallbackName($fallbackName)
  {
    $this->fallbackName = $fallbackName;
  }
  
  public function getFallbackName()
  {
    return $this->fallbackName;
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
}


class_alias(ChannelGrouping::class, 'Google_Service_DoubleClickBidManager_ChannelGrouping');
