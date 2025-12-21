<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationRunDataSource extends \Google\Model
{
  protected $bigqueryRequestSetType = GoogleCloudAiplatformV1BigQueryRequestSet::class;
  protected $bigqueryRequestSetDataType = '';
  
  public $evaluationSet;

  
  public function setBigqueryRequestSet(GoogleCloudAiplatformV1BigQueryRequestSet $bigqueryRequestSet)
  {
    $this->bigqueryRequestSet = $bigqueryRequestSet;
  }
  
  public function getBigqueryRequestSet()
  {
    return $this->bigqueryRequestSet;
  }
  
  public function setEvaluationSet($evaluationSet)
  {
    $this->evaluationSet = $evaluationSet;
  }
  
  public function getEvaluationSet()
  {
    return $this->evaluationSet;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationRunDataSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationRunDataSource');
