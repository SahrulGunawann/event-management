<?php


namespace Google\Service\Testing;

class ManualSharding extends \Google\Collection
{
  protected $collection_key = 'testTargetsForShard';
  protected $testTargetsForShardType = TestTargetsForShard::class;
  protected $testTargetsForShardDataType = 'array';

  
  public function setTestTargetsForShard($testTargetsForShard)
  {
    $this->testTargetsForShard = $testTargetsForShard;
  }
  
  public function getTestTargetsForShard()
  {
    return $this->testTargetsForShard;
  }
}


class_alias(ManualSharding::class, 'Google_Service_Testing_ManualSharding');
