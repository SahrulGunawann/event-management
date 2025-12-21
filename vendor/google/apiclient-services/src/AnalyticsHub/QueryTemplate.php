<?php


namespace Google\Service\AnalyticsHub;

class QueryTemplate extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_DRAFTED = 'DRAFTED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_DELETED = 'DELETED';
  
  public const STATE_APPROVED = 'APPROVED';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $documentation;
  
  public $name;
  
  public $primaryContact;
  
  public $proposer;
  protected $routineType = Routine::class;
  protected $routineDataType = '';
  
  public $state;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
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
  
  public function setDocumentation($documentation)
  {
    $this->documentation = $documentation;
  }
  
  public function getDocumentation()
  {
    return $this->documentation;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrimaryContact($primaryContact)
  {
    $this->primaryContact = $primaryContact;
  }
  
  public function getPrimaryContact()
  {
    return $this->primaryContact;
  }
  
  public function setProposer($proposer)
  {
    $this->proposer = $proposer;
  }
  
  public function getProposer()
  {
    return $this->proposer;
  }
  
  public function setRoutine(Routine $routine)
  {
    $this->routine = $routine;
  }
  
  public function getRoutine()
  {
    return $this->routine;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(QueryTemplate::class, 'Google_Service_AnalyticsHub_QueryTemplate');
