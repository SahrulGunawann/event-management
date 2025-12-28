<?php


namespace Google\Service\DisplayVideo;

class UserRewardedContentTargetingOptionDetails extends \Google\Model
{
  
  public const USER_REWARDED_CONTENT_USER_REWARDED_CONTENT_UNSPECIFIED = 'USER_REWARDED_CONTENT_UNSPECIFIED';
  
  public const USER_REWARDED_CONTENT_USER_REWARDED_CONTENT_USER_REWARDED = 'USER_REWARDED_CONTENT_USER_REWARDED';
  
  public const USER_REWARDED_CONTENT_USER_REWARDED_CONTENT_NOT_USER_REWARDED = 'USER_REWARDED_CONTENT_NOT_USER_REWARDED';
  
  public $userRewardedContent;

  
  public function setUserRewardedContent($userRewardedContent)
  {
    $this->userRewardedContent = $userRewardedContent;
  }
  
  public function getUserRewardedContent()
  {
    return $this->userRewardedContent;
  }
}


class_alias(UserRewardedContentTargetingOptionDetails::class, 'Google_Service_DisplayVideo_UserRewardedContentTargetingOptionDetails');
