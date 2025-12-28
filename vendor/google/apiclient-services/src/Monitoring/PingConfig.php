<?php


namespace Google\Service\Monitoring;

class PingConfig extends \Google\Model
{
  
  public $pingsCount;

  
  public function setPingsCount($pingsCount)
  {
    $this->pingsCount = $pingsCount;
  }
  
  public function getPingsCount()
  {
    return $this->pingsCount;
  }
}


class_alias(PingConfig::class, 'Google_Service_Monitoring_PingConfig');
