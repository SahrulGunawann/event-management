<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1RequestMetadata extends \Google\Model
{
  protected $userInfoType = GoogleCloudContentwarehouseV1UserInfo::class;
  protected $userInfoDataType = '';

  
  public function setUserInfo(GoogleCloudContentwarehouseV1UserInfo $userInfo)
  {
    $this->userInfo = $userInfo;
  }
  
  public function getUserInfo()
  {
    return $this->userInfo;
  }
}


class_alias(GoogleCloudContentwarehouseV1RequestMetadata::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1RequestMetadata');
