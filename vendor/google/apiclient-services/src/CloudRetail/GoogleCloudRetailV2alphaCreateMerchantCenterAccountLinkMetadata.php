<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaCreateMerchantCenterAccountLinkMetadata extends \Google\Model
{
  
  public $createTime;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudRetailV2alphaCreateMerchantCenterAccountLinkMetadata::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaCreateMerchantCenterAccountLinkMetadata');
