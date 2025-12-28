<?php


namespace Google\Service\SecurityCommandCenter;

class PathNode extends \Google\Collection
{
  protected $collection_key = 'associatedFindings';
  protected $associatedFindingsType = AssociatedFinding::class;
  protected $associatedFindingsDataType = 'array';
  
  public $displayName;
  
  public $resource;
  
  public $resourceType;

  
  public function setAssociatedFindings($associatedFindings)
  {
    $this->associatedFindings = $associatedFindings;
  }
  
  public function getAssociatedFindings()
  {
    return $this->associatedFindings;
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
}


class_alias(PathNode::class, 'Google_Service_SecurityCommandCenter_PathNode');
