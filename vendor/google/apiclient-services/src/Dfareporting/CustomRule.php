<?php


namespace Google\Service\Dfareporting;

class CustomRule extends \Google\Collection
{
  protected $collection_key = 'ruleBlocks';
  
  public $name;
  
  public $priority;
  protected $ruleBlocksType = RuleBlock::class;
  protected $ruleBlocksDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setRuleBlocks($ruleBlocks)
  {
    $this->ruleBlocks = $ruleBlocks;
  }
  
  public function getRuleBlocks()
  {
    return $this->ruleBlocks;
  }
}


class_alias(CustomRule::class, 'Google_Service_Dfareporting_CustomRule');
