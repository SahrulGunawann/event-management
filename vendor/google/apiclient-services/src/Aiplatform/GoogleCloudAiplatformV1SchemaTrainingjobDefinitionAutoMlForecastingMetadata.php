<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlForecastingMetadata extends \Google\Model
{
  
  public $evaluatedDataItemsBigqueryUri;
  
  public $trainCostMilliNodeHours;

  
  public function setEvaluatedDataItemsBigqueryUri($evaluatedDataItemsBigqueryUri)
  {
    $this->evaluatedDataItemsBigqueryUri = $evaluatedDataItemsBigqueryUri;
  }
  
  public function getEvaluatedDataItemsBigqueryUri()
  {
    return $this->evaluatedDataItemsBigqueryUri;
  }
  
  public function setTrainCostMilliNodeHours($trainCostMilliNodeHours)
  {
    $this->trainCostMilliNodeHours = $trainCostMilliNodeHours;
  }
  
  public function getTrainCostMilliNodeHours()
  {
    return $this->trainCostMilliNodeHours;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlForecastingMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlForecastingMetadata');
