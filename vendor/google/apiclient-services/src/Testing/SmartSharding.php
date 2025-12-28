<?php


namespace Google\Service\Testing;

class SmartSharding extends \Google\Model
{
  
  public $targetedShardDuration;

  
  public function setTargetedShardDuration($targetedShardDuration)
  {
    $this->targetedShardDuration = $targetedShardDuration;
  }
  
  public function getTargetedShardDuration()
  {
    return $this->targetedShardDuration;
  }
}


class_alias(SmartSharding::class, 'Google_Service_Testing_SmartSharding');
