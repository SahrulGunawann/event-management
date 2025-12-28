<?php


namespace Google\Service\ServiceUsage;

class BatchCreateAdminOverridesResponse extends \Google\Collection
{
  protected $collection_key = 'overrides';
  protected $overridesType = QuotaOverride::class;
  protected $overridesDataType = 'array';

  
  public function setOverrides($overrides)
  {
    $this->overrides = $overrides;
  }
  
  public function getOverrides()
  {
    return $this->overrides;
  }
}


class_alias(BatchCreateAdminOverridesResponse::class, 'Google_Service_ServiceUsage_BatchCreateAdminOverridesResponse');
