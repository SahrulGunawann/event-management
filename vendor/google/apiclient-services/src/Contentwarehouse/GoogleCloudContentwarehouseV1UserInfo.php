<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1UserInfo extends \Google\Collection
{
  protected $collection_key = 'groupIds';
  
  public $groupIds;
  
  public $id;

  
  public function setGroupIds($groupIds)
  {
    $this->groupIds = $groupIds;
  }
  
  public function getGroupIds()
  {
    return $this->groupIds;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(GoogleCloudContentwarehouseV1UserInfo::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1UserInfo');
