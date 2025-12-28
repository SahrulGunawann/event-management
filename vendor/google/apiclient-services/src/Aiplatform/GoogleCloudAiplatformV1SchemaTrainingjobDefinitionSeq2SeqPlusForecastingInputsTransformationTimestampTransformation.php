<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionSeq2SeqPlusForecastingInputsTransformationTimestampTransformation extends \Google\Model
{
  
  public $columnName;
  
  public $timeFormat;

  
  public function setColumnName($columnName)
  {
    $this->columnName = $columnName;
  }
  
  public function getColumnName()
  {
    return $this->columnName;
  }
  
  public function setTimeFormat($timeFormat)
  {
    $this->timeFormat = $timeFormat;
  }
  
  public function getTimeFormat()
  {
    return $this->timeFormat;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionSeq2SeqPlusForecastingInputsTransformationTimestampTransformation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionSeq2SeqPlusForecastingInputsTransformationTimestampTransformation');
