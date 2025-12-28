<?php


namespace Google\Service\BigtableAdmin;

class GcRule extends \Google\Model
{
  protected $intersectionType = Intersection::class;
  protected $intersectionDataType = '';
  
  public $maxAge;
  
  public $maxNumVersions;
  protected $unionType = Union::class;
  protected $unionDataType = '';

  
  public function setIntersection(Intersection $intersection)
  {
    $this->intersection = $intersection;
  }
  
  public function getIntersection()
  {
    return $this->intersection;
  }
  
  public function setMaxAge($maxAge)
  {
    $this->maxAge = $maxAge;
  }
  
  public function getMaxAge()
  {
    return $this->maxAge;
  }
  
  public function setMaxNumVersions($maxNumVersions)
  {
    $this->maxNumVersions = $maxNumVersions;
  }
  
  public function getMaxNumVersions()
  {
    return $this->maxNumVersions;
  }
  
  public function setUnion(Union $union)
  {
    $this->union = $union;
  }
  
  public function getUnion()
  {
    return $this->union;
  }
}


class_alias(GcRule::class, 'Google_Service_BigtableAdmin_GcRule');
