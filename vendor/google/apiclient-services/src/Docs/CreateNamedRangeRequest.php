<?php


namespace Google\Service\Docs;

class CreateNamedRangeRequest extends \Google\Model
{
  
  public $name;
  protected $rangeType = Range::class;
  protected $rangeDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRange(Range $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(CreateNamedRangeRequest::class, 'Google_Service_Docs_CreateNamedRangeRequest');
