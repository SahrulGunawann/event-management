<?php


namespace Google\Service\ServiceUsage;

class ImportConsumerOverridesResponse extends \Google\Collection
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


class_alias(ImportConsumerOverridesResponse::class, 'Google_Service_ServiceUsage_ImportConsumerOverridesResponse');
