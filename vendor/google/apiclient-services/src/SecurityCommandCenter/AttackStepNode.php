<?php


namespace Google\Service\SecurityCommandCenter;

class AttackStepNode extends \Google\Model
{
  
  public const TYPE_NODE_TYPE_UNSPECIFIED = 'NODE_TYPE_UNSPECIFIED';
  
  public const TYPE_NODE_TYPE_AND = 'NODE_TYPE_AND';
  
  public const TYPE_NODE_TYPE_OR = 'NODE_TYPE_OR';
  
  public const TYPE_NODE_TYPE_DEFENSE = 'NODE_TYPE_DEFENSE';
  
  public const TYPE_NODE_TYPE_ATTACKER = 'NODE_TYPE_ATTACKER';
  
  public $description;
  
  public $displayName;
  
  public $labels;
  
  public $type;
  
  public $uuid;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUuid($uuid)
  {
    $this->uuid = $uuid;
  }
  
  public function getUuid()
  {
    return $this->uuid;
  }
}


class_alias(AttackStepNode::class, 'Google_Service_SecurityCommandCenter_AttackStepNode');
