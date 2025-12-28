<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionTftForecastingInputsTransformationTimestampTransformation extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionTftForecastingInputsTransformationTimestampTransformation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionTftForecastingInputsTransformationTimestampTransformation');
