<?php


namespace Google\Service\CloudHealthcare;

class GroupOrSegment extends \Google\Model
{
  protected $groupType = SchemaGroup::class;
  protected $groupDataType = '';
  protected $segmentType = SchemaSegment::class;
  protected $segmentDataType = '';

  
  public function setGroup(SchemaGroup $group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setSegment(SchemaSegment $segment)
  {
    $this->segment = $segment;
  }
  
  public function getSegment()
  {
    return $this->segment;
  }
}


class_alias(GroupOrSegment::class, 'Google_Service_CloudHealthcare_GroupOrSegment');
