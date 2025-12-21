<?php


namespace Google\Service\CloudRedis;

class TenantProjectProxy extends \Google\Collection
{
  protected $collection_key = 'projectNumbers';
  
  public $projectNumbers;

  
  public function setProjectNumbers($projectNumbers)
  {
    $this->projectNumbers = $projectNumbers;
  }
  
  public function getProjectNumbers()
  {
    return $this->projectNumbers;
  }
}


class_alias(TenantProjectProxy::class, 'Google_Service_CloudRedis_TenantProjectProxy');
