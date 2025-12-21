<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GoogleSearchRetrieval extends \Google\Model
{
  protected $dynamicRetrievalConfigType = GoogleCloudAiplatformV1DynamicRetrievalConfig::class;
  protected $dynamicRetrievalConfigDataType = '';

  
  public function setDynamicRetrievalConfig(GoogleCloudAiplatformV1DynamicRetrievalConfig $dynamicRetrievalConfig)
  {
    $this->dynamicRetrievalConfig = $dynamicRetrievalConfig;
  }
  
  public function getDynamicRetrievalConfig()
  {
    return $this->dynamicRetrievalConfig;
  }
}


class_alias(GoogleCloudAiplatformV1GoogleSearchRetrieval::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GoogleSearchRetrieval');
