<?php


namespace Google\Service\SecurityPosture;

class PostureTemplate extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DEPRECATED = 'DEPRECATED';
  protected $collection_key = 'policySets';
  
  public $categories;
  
  public $description;
  
  public $name;
  protected $policySetsType = PolicySet::class;
  protected $policySetsDataType = 'array';
  
  public $revisionId;
  
  public $state;

  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPolicySets($policySets)
  {
    $this->policySets = $policySets;
  }
  
  public function getPolicySets()
  {
    return $this->policySets;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(PostureTemplate::class, 'Google_Service_SecurityPosture_PostureTemplate');
