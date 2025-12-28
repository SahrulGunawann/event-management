<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedChatItem extends \Google\Collection
{
  protected $collection_key = 'activityInfo';
  protected $activityInfoType = AppsDynamiteSharedChatItemActivityInfo::class;
  protected $activityInfoDataType = 'array';
  protected $groupInfoType = AppsDynamiteSharedChatItemGroupInfo::class;
  protected $groupInfoDataType = '';
  protected $messageInfoType = AppsDynamiteSharedMessageInfo::class;
  protected $messageInfoDataType = '';

  
  public function setActivityInfo($activityInfo)
  {
    $this->activityInfo = $activityInfo;
  }
  
  public function getActivityInfo()
  {
    return $this->activityInfo;
  }
  
  public function setGroupInfo(AppsDynamiteSharedChatItemGroupInfo $groupInfo)
  {
    $this->groupInfo = $groupInfo;
  }
  
  public function getGroupInfo()
  {
    return $this->groupInfo;
  }
  
  public function setMessageInfo(AppsDynamiteSharedMessageInfo $messageInfo)
  {
    $this->messageInfo = $messageInfo;
  }
  
  public function getMessageInfo()
  {
    return $this->messageInfo;
  }
}


class_alias(AppsDynamiteSharedChatItem::class, 'Google_Service_CloudSearch_AppsDynamiteSharedChatItem');
