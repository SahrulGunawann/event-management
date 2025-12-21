<?php


namespace Google\Service\Slides;

class Range extends \Google\Model
{
  
  public const TYPE_RANGE_TYPE_UNSPECIFIED = 'RANGE_TYPE_UNSPECIFIED';
  
  public const TYPE_FIXED_RANGE = 'FIXED_RANGE';
  
  public const TYPE_FROM_START_INDEX = 'FROM_START_INDEX';
  
  public const TYPE_ALL = 'ALL';
  
  public $endIndex;
  
  public $startIndex;
  
  public $type;

  
  public function setEndIndex($endIndex)
  {
    $this->endIndex = $endIndex;
  }
  
  public function getEndIndex()
  {
    return $this->endIndex;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Range::class, 'Google_Service_Slides_Range');
