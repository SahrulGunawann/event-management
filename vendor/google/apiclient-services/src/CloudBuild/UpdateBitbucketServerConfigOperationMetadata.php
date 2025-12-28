<?php


namespace Google\Service\CloudBuild;

class UpdateBitbucketServerConfigOperationMetadata extends \Google\Model
{
  
  public $bitbucketServerConfig;
  
  public $completeTime;
  
  public $createTime;

  
  public function setBitbucketServerConfig($bitbucketServerConfig)
  {
    $this->bitbucketServerConfig = $bitbucketServerConfig;
  }
  
  public function getBitbucketServerConfig()
  {
    return $this->bitbucketServerConfig;
  }
  
  public function setCompleteTime($completeTime)
  {
    $this->completeTime = $completeTime;
  }
  
  public function getCompleteTime()
  {
    return $this->completeTime;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
}


class_alias(UpdateBitbucketServerConfigOperationMetadata::class, 'Google_Service_CloudBuild_UpdateBitbucketServerConfigOperationMetadata');
