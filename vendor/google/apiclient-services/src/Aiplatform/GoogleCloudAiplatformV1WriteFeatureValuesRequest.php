<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1WriteFeatureValuesRequest extends \Google\Collection
{
  protected $collection_key = 'payloads';
  protected $payloadsType = GoogleCloudAiplatformV1WriteFeatureValuesPayload::class;
  protected $payloadsDataType = 'array';

  
  public function setPayloads($payloads)
  {
    $this->payloads = $payloads;
  }
  
  public function getPayloads()
  {
    return $this->payloads;
  }
}


class_alias(GoogleCloudAiplatformV1WriteFeatureValuesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1WriteFeatureValuesRequest');
