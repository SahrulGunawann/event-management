<?php


namespace Google\Service\Spanner;

class PlanNode extends \Google\Collection
{
  
  public const KIND_KIND_UNSPECIFIED = 'KIND_UNSPECIFIED';
  
  public const KIND_RELATIONAL = 'RELATIONAL';
  
  public const KIND_SCALAR = 'SCALAR';
  protected $collection_key = 'childLinks';
  protected $childLinksType = ChildLink::class;
  protected $childLinksDataType = 'array';
  
  public $displayName;
  
  public $executionStats;
  
  public $index;
  
  public $kind;
  
  public $metadata;
  protected $shortRepresentationType = ShortRepresentation::class;
  protected $shortRepresentationDataType = '';

  
  public function setChildLinks($childLinks)
  {
    $this->childLinks = $childLinks;
  }
  
  public function getChildLinks()
  {
    return $this->childLinks;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExecutionStats($executionStats)
  {
    $this->executionStats = $executionStats;
  }
  
  public function getExecutionStats()
  {
    return $this->executionStats;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setShortRepresentation(ShortRepresentation $shortRepresentation)
  {
    $this->shortRepresentation = $shortRepresentation;
  }
  
  public function getShortRepresentation()
  {
    return $this->shortRepresentation;
  }
}


class_alias(PlanNode::class, 'Google_Service_Spanner_PlanNode');
