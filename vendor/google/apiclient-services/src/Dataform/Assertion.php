<?php


namespace Google\Service\Dataform;

class Assertion extends \Google\Collection
{
  protected $collection_key = 'tags';
  protected $dependencyTargetsType = Target::class;
  protected $dependencyTargetsDataType = 'array';
  
  public $disabled;
  protected $parentActionType = Target::class;
  protected $parentActionDataType = '';
  protected $relationDescriptorType = RelationDescriptor::class;
  protected $relationDescriptorDataType = '';
  
  public $selectQuery;
  
  public $tags;

  
  public function setDependencyTargets($dependencyTargets)
  {
    $this->dependencyTargets = $dependencyTargets;
  }
  
  public function getDependencyTargets()
  {
    return $this->dependencyTargets;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setParentAction(Target $parentAction)
  {
    $this->parentAction = $parentAction;
  }
  
  public function getParentAction()
  {
    return $this->parentAction;
  }
  
  public function setRelationDescriptor(RelationDescriptor $relationDescriptor)
  {
    $this->relationDescriptor = $relationDescriptor;
  }
  
  public function getRelationDescriptor()
  {
    return $this->relationDescriptor;
  }
  
  public function setSelectQuery($selectQuery)
  {
    $this->selectQuery = $selectQuery;
  }
  
  public function getSelectQuery()
  {
    return $this->selectQuery;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(Assertion::class, 'Google_Service_Dataform_Assertion');
