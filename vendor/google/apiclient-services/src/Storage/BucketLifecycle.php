<?php


namespace Google\Service\Storage;

class BucketLifecycle extends \Google\Collection
{
  protected $collection_key = 'rule';
  protected $ruleType = BucketLifecycleRule::class;
  protected $ruleDataType = 'array';

  
  public function setRule($rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
}


class_alias(BucketLifecycle::class, 'Google_Service_Storage_BucketLifecycle');
