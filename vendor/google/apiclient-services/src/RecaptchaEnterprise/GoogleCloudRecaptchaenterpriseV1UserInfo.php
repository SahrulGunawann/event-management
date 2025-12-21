<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1UserInfo extends \Google\Collection
{
  protected $collection_key = 'userIds';
  
  public $accountId;
  
  public $createAccountTime;
  protected $userIdsType = GoogleCloudRecaptchaenterpriseV1UserId::class;
  protected $userIdsDataType = 'array';

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setCreateAccountTime($createAccountTime)
  {
    $this->createAccountTime = $createAccountTime;
  }
  
  public function getCreateAccountTime()
  {
    return $this->createAccountTime;
  }
  
  public function setUserIds($userIds)
  {
    $this->userIds = $userIds;
  }
  
  public function getUserIds()
  {
    return $this->userIds;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1UserInfo::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1UserInfo');
