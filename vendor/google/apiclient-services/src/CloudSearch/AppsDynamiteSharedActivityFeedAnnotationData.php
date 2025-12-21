<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedActivityFeedAnnotationData extends \Google\Model
{
  
  public $activityFeedMessageCreateTime;
  protected $activityFeedMessageIdType = MessageId::class;
  protected $activityFeedMessageIdDataType = '';
  protected $chatItemType = AppsDynamiteSharedChatItem::class;
  protected $chatItemDataType = '';
  protected $sharedUserInfoType = UserInfo::class;
  protected $sharedUserInfoDataType = '';
  protected $userInfoType = AppsDynamiteSharedActivityFeedAnnotationDataUserInfo::class;
  protected $userInfoDataType = '';

  
  public function setActivityFeedMessageCreateTime($activityFeedMessageCreateTime)
  {
    $this->activityFeedMessageCreateTime = $activityFeedMessageCreateTime;
  }
  
  public function getActivityFeedMessageCreateTime()
  {
    return $this->activityFeedMessageCreateTime;
  }
  
  public function setActivityFeedMessageId(MessageId $activityFeedMessageId)
  {
    $this->activityFeedMessageId = $activityFeedMessageId;
  }
  
  public function getActivityFeedMessageId()
  {
    return $this->activityFeedMessageId;
  }
  
  public function setChatItem(AppsDynamiteSharedChatItem $chatItem)
  {
    $this->chatItem = $chatItem;
  }
  
  public function getChatItem()
  {
    return $this->chatItem;
  }
  
  public function setSharedUserInfo(UserInfo $sharedUserInfo)
  {
    $this->sharedUserInfo = $sharedUserInfo;
  }
  
  public function getSharedUserInfo()
  {
    return $this->sharedUserInfo;
  }
  
  public function setUserInfo(AppsDynamiteSharedActivityFeedAnnotationDataUserInfo $userInfo)
  {
    $this->userInfo = $userInfo;
  }
  
  public function getUserInfo()
  {
    return $this->userInfo;
  }
}


class_alias(AppsDynamiteSharedActivityFeedAnnotationData::class, 'Google_Service_CloudSearch_AppsDynamiteSharedActivityFeedAnnotationData');
