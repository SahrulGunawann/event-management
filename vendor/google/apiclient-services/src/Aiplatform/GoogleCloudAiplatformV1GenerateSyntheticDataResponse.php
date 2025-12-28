<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerateSyntheticDataResponse extends \Google\Collection
{
  protected $collection_key = 'syntheticExamples';
  protected $syntheticExamplesType = GoogleCloudAiplatformV1SyntheticExample::class;
  protected $syntheticExamplesDataType = 'array';

  
  public function setSyntheticExamples($syntheticExamples)
  {
    $this->syntheticExamples = $syntheticExamples;
  }
  
  public function getSyntheticExamples()
  {
    return $this->syntheticExamples;
  }
}


class_alias(GoogleCloudAiplatformV1GenerateSyntheticDataResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerateSyntheticDataResponse');
