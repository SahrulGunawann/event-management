<?php


namespace Google\Service\Dataform;

class Notebook extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $contents;
  protected $dependencyTargetsType = Target::class;
  protected $dependencyTargetsDataType = 'array';
  
  public $disabled;
  
  public $tags;

  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
  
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
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(Notebook::class, 'Google_Service_Dataform_Notebook');
