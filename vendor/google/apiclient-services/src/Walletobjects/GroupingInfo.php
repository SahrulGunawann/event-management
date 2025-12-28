<?php


namespace Google\Service\Walletobjects;

class GroupingInfo extends \Google\Model
{
  
  public $groupingId;
  
  public $sortIndex;

  
  public function setGroupingId($groupingId)
  {
    $this->groupingId = $groupingId;
  }
  
  public function getGroupingId()
  {
    return $this->groupingId;
  }
  
  public function setSortIndex($sortIndex)
  {
    $this->sortIndex = $sortIndex;
  }
  
  public function getSortIndex()
  {
    return $this->sortIndex;
  }
}


class_alias(GroupingInfo::class, 'Google_Service_Walletobjects_GroupingInfo');
