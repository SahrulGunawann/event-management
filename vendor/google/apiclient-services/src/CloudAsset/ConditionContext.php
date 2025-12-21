<?php


namespace Google\Service\CloudAsset;

class ConditionContext extends \Google\Model
{
  
  public $accessTime;

  
  public function setAccessTime($accessTime)
  {
    $this->accessTime = $accessTime;
  }
  
  public function getAccessTime()
  {
    return $this->accessTime;
  }
}


class_alias(ConditionContext::class, 'Google_Service_CloudAsset_ConditionContext');
