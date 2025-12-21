<?php


namespace Google\Service\Iam;

class GoogleIamV2PolicyOperationMetadata extends \Google\Model
{
  
  public $createTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
}


class_alias(GoogleIamV2PolicyOperationMetadata::class, 'Google_Service_Iam_GoogleIamV2PolicyOperationMetadata');
