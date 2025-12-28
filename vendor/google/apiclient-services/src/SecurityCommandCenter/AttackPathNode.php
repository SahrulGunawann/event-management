<?php


namespace Google\Service\SecurityCommandCenter;

class AttackPathNode extends \Google\Collection
{
  protected $collection_key = 'attackSteps';
  protected $associatedFindingsType = PathNodeAssociatedFinding::class;
  protected $associatedFindingsDataType = 'array';
  protected $attackStepsType = AttackStepNode::class;
  protected $attackStepsDataType = 'array';
  
  public $displayName;
  
  public $resource;
  
  public $resourceType;
  
  public $uuid;

  
  public function setAssociatedFindings($associatedFindings)
  {
    $this->associatedFindings = $associatedFindings;
  }
  
  public function getAssociatedFindings()
  {
    return $this->associatedFindings;
  }
  
  public function setAttackSteps($attackSteps)
  {
    $this->attackSteps = $attackSteps;
  }
  
  public function getAttackSteps()
  {
    return $this->attackSteps;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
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


class_alias(AttackPathNode::class, 'Google_Service_SecurityCommandCenter_AttackPathNode');
