<?php


namespace Google\Service\Dataform;

class Operations extends \Google\Collection
{
  protected $collection_key = 'tags';
  protected $dependencyTargetsType = Target::class;
  protected $dependencyTargetsDataType = 'array';
  
  public $disabled;
  
  public $hasOutput;
  
  public $queries;
  protected $relationDescriptorType = RelationDescriptor::class;
  protected $relationDescriptorDataType = '';
  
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
  
  public function setHasOutput($hasOutput)
  {
    $this->hasOutput = $hasOutput;
  }
  
  public function getHasOutput()
  {
    return $this->hasOutput;
  }
  
  public function setQueries($queries)
  {
    $this->queries = $queries;
  }
  
  public function getQueries()
  {
    return $this->queries;
  }
  
  public function setRelationDescriptor(RelationDescriptor $relationDescriptor)
  {
    $this->relationDescriptor = $relationDescriptor;
  }
  
  public function getRelationDescriptor()
  {
    return $this->relationDescriptor;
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


class_alias(Operations::class, 'Google_Service_Dataform_Operations');
