<?php


namespace Google\Service\YouTubeAnalytics;

class GroupContentDetails extends \Google\Model
{
  
  public $itemCount;
  
  public $itemType;

  
  public function setItemCount($itemCount)
  {
    $this->itemCount = $itemCount;
  }
  
  public function getItemCount()
  {
    return $this->itemCount;
  }
  
  public function setItemType($itemType)
  {
    $this->itemType = $itemType;
  }
  
  public function getItemType()
  {
    return $this->itemType;
  }
}


class_alias(GroupContentDetails::class, 'Google_Service_YouTubeAnalytics_GroupContentDetails');
