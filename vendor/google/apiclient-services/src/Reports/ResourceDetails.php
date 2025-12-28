<?php


namespace Google\Service\Reports;

class ResourceDetails extends \Google\Collection
{
  protected $collection_key = 'appliedLabels';
  protected $appliedLabelsType = AppliedLabel::class;
  protected $appliedLabelsDataType = 'array';
  
  public $id;
  
  public $relation;
  
  public $title;
  
  public $type;

  
  public function setAppliedLabels($appliedLabels)
  {
    $this->appliedLabels = $appliedLabels;
  }
  
  public function getAppliedLabels()
  {
    return $this->appliedLabels;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setRelation($relation)
  {
    $this->relation = $relation;
  }
  
  public function getRelation()
  {
    return $this->relation;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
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


class_alias(ResourceDetails::class, 'Google_Service_Reports_ResourceDetails');
