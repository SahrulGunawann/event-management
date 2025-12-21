<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationRunMetricRubricBasedMetricSpecRepeatedRubrics extends \Google\Collection
{
  protected $collection_key = 'rubrics';
  protected $rubricsType = GoogleCloudAiplatformV1Rubric::class;
  protected $rubricsDataType = 'array';

  
  public function setRubrics($rubrics)
  {
    $this->rubrics = $rubrics;
  }
  
  public function getRubrics()
  {
    return $this->rubrics;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationRunMetricRubricBasedMetricSpecRepeatedRubrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationRunMetricRubricBasedMetricSpecRepeatedRubrics');
