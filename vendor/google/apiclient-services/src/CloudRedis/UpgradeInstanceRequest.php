<?php


namespace Google\Service\CloudRedis;

class UpgradeInstanceRequest extends \Google\Model
{
  
  public $redisVersion;

  
  public function setRedisVersion($redisVersion)
  {
    $this->redisVersion = $redisVersion;
  }
  
  public function getRedisVersion()
  {
    return $this->redisVersion;
  }
}


class_alias(UpgradeInstanceRequest::class, 'Google_Service_CloudRedis_UpgradeInstanceRequest');
