<?php


namespace Google\Service\WorkflowExecutions;

class NavigationInfo extends \Google\Collection
{
  protected $collection_key = 'children';
  
  public $children;
  
  public $next;
  
  public $parent;
  
  public $previous;

  
  public function setChildren($children)
  {
    $this->children = $children;
  }
  
  public function getChildren()
  {
    return $this->children;
  }
  
  public function setNext($next)
  {
    $this->next = $next;
  }
  
  public function getNext()
  {
    return $this->next;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setPrevious($previous)
  {
    $this->previous = $previous;
  }
  
  public function getPrevious()
  {
    return $this->previous;
  }
}


class_alias(NavigationInfo::class, 'Google_Service_WorkflowExecutions_NavigationInfo');
