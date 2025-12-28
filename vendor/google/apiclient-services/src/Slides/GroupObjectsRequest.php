<?php


namespace Google\Service\Slides;

class GroupObjectsRequest extends \Google\Collection
{
  protected $collection_key = 'childrenObjectIds';
  
  public $childrenObjectIds;
  
  public $groupObjectId;

  
  public function setChildrenObjectIds($childrenObjectIds)
  {
    $this->childrenObjectIds = $childrenObjectIds;
  }
  
  public function getChildrenObjectIds()
  {
    return $this->childrenObjectIds;
  }
  
  public function setGroupObjectId($groupObjectId)
  {
    $this->groupObjectId = $groupObjectId;
  }
  
  public function getGroupObjectId()
  {
    return $this->groupObjectId;
  }
}


class_alias(GroupObjectsRequest::class, 'Google_Service_Slides_GroupObjectsRequest');
