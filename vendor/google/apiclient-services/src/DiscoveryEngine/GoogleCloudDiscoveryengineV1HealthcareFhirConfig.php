<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1HealthcareFhirConfig extends \Google\Model
{
  
  public $enableConfigurableSchema;
  
  public $enableStaticIndexingForBatchIngestion;

  
  public function setEnableConfigurableSchema($enableConfigurableSchema)
  {
    $this->enableConfigurableSchema = $enableConfigurableSchema;
  }
  
  public function getEnableConfigurableSchema()
  {
    return $this->enableConfigurableSchema;
  }
  
  public function setEnableStaticIndexingForBatchIngestion($enableStaticIndexingForBatchIngestion)
  {
    $this->enableStaticIndexingForBatchIngestion = $enableStaticIndexingForBatchIngestion;
  }
  
  public function getEnableStaticIndexingForBatchIngestion()
  {
    return $this->enableStaticIndexingForBatchIngestion;
  }
}


class_alias(GoogleCloudDiscoveryengineV1HealthcareFhirConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1HealthcareFhirConfig');
