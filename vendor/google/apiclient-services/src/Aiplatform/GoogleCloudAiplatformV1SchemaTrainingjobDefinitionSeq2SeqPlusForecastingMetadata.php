<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionSeq2SeqPlusForecastingMetadata extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionSeq2SeqPlusForecastingMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionSeq2SeqPlusForecastingMetadata');
