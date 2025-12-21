<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerateInstanceRubricsResponse extends \Google\Collection
{
  protected $collection_key = 'generatedRubrics';
  protected $generatedRubricsType = GoogleCloudAiplatformV1Rubric::class;
  protected $generatedRubricsDataType = 'array';

  
  public function setGeneratedRubrics($generatedRubrics)
  {
    $this->generatedRubrics = $generatedRubrics;
  }
  
  public function getGeneratedRubrics()
  {
    return $this->generatedRubrics;
  }
}


class_alias(GoogleCloudAiplatformV1GenerateInstanceRubricsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerateInstanceRubricsResponse');
