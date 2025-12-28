<?php


namespace Google\Service\ServiceConsumerManagement;

class V1Beta1BatchCreateProducerOverridesResponse extends \Google\Collection
{
  protected $collection_key = 'overrides';
  protected $overridesType = V1Beta1QuotaOverride::class;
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


class_alias(V1Beta1BatchCreateProducerOverridesResponse::class, 'Google_Service_ServiceConsumerManagement_V1Beta1BatchCreateProducerOverridesResponse');
