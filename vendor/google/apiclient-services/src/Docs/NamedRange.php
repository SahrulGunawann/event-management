<?php


namespace Google\Service\Docs;

class NamedRange extends \Google\Collection
{
  protected $collection_key = 'ranges';
  
  public $name;
  
  public $namedRangeId;
  protected $rangesType = Range::class;
  protected $rangesDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNamedRangeId($namedRangeId)
  {
    $this->namedRangeId = $namedRangeId;
  }
  
  public function getNamedRangeId()
  {
    return $this->namedRangeId;
  }
  
  public function setRanges($ranges)
  {
    $this->ranges = $ranges;
  }
  
  public function getRanges()
  {
    return $this->ranges;
  }
}


class_alias(NamedRange::class, 'Google_Service_Docs_NamedRange');
