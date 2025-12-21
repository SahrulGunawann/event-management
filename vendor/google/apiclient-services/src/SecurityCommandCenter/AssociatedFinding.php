<?php


namespace Google\Service\SecurityCommandCenter;

class AssociatedFinding extends \Google\Model
{
  
  public $canonicalFindingName;
  
  public $findingCategory;
  
  public $name;

  
  public function setCanonicalFindingName($canonicalFindingName)
  {
    $this->canonicalFindingName = $canonicalFindingName;
  }
  
  public function getCanonicalFindingName()
  {
    return $this->canonicalFindingName;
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


class_alias(AssociatedFinding::class, 'Google_Service_SecurityCommandCenter_AssociatedFinding');
