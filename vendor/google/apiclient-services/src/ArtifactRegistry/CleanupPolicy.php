<?php


namespace Google\Service\ArtifactRegistry;

class CleanupPolicy extends \Google\Model
{
  
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  
  public const ACTION_DELETE = 'DELETE';
  
  public const ACTION_KEEP = 'KEEP';
  
  public $action;
  protected $conditionType = CleanupPolicyCondition::class;
  protected $conditionDataType = '';
  
  public $id;
  protected $mostRecentVersionsType = CleanupPolicyMostRecentVersions::class;
  protected $mostRecentVersionsDataType = '';

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setCondition(CleanupPolicyCondition $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMostRecentVersions(CleanupPolicyMostRecentVersions $mostRecentVersions)
  {
    $this->mostRecentVersions = $mostRecentVersions;
  }
  
  public function getMostRecentVersions()
  {
    return $this->mostRecentVersions;
  }
}


class_alias(CleanupPolicy::class, 'Google_Service_ArtifactRegistry_CleanupPolicy');
