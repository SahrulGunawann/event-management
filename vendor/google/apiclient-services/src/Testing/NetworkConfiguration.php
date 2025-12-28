<?php


namespace Google\Service\Testing;

class NetworkConfiguration extends \Google\Model
{
  protected $downRuleType = TrafficRule::class;
  protected $downRuleDataType = '';
  
  public $id;
  protected $upRuleType = TrafficRule::class;
  protected $upRuleDataType = '';

  
  public function setDownRule(TrafficRule $downRule)
  {
    $this->downRule = $downRule;
  }
  
  public function getDownRule()
  {
    return $this->downRule;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setUpRule(TrafficRule $upRule)
  {
    $this->upRule = $upRule;
  }
  
  public function getUpRule()
  {
    return $this->upRule;
  }
}


class_alias(NetworkConfiguration::class, 'Google_Service_Testing_NetworkConfiguration');
