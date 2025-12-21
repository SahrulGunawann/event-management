<?php


namespace Google\Service\Iam;

class PolicyOperationMetadata extends \Google\Model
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


class_alias(PolicyOperationMetadata::class, 'Google_Service_Iam_PolicyOperationMetadata');
