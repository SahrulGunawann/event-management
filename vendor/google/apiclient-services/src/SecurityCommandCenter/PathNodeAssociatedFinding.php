<?php


namespace Google\Service\SecurityCommandCenter;

class PathNodeAssociatedFinding extends \Google\Model
{
  
  public $canonicalFinding;
  
  public $findingCategory;
  
  public $name;

  
  public function setCanonicalFinding($canonicalFinding)
  {
    $this->canonicalFinding = $canonicalFinding;
  }
  
  public function getCanonicalFinding()
  {
    return $this->canonicalFinding;
  }
  
  public function setFindingCategory($findingCategory)
  {
    $this->findingCategory = $findingCategory;
  }
  
  public function getFindingCategory()
  {
    return $this->findingCategory;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(PathNodeAssociatedFinding::class, 'Google_Service_SecurityCommandCenter_PathNodeAssociatedFinding');
