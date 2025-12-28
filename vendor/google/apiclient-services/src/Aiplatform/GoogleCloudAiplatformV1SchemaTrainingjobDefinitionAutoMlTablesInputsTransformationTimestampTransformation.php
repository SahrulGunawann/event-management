<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlTablesInputsTransformationTimestampTransformation extends \Google\Model
{
  
  public $columnName;
  
  public $invalidValuesAllowed;
  
  public $timeFormat;

  
  public function setColumnName($columnName)
  {
    $this->columnName = $columnName;
  }
  
  public function getColumnName()
  {
    return $this->columnName;
  }
  
  public function setInvalidValuesAllowed($invalidValuesAllowed)
  {
    $this->invalidValuesAllowed = $invalidValuesAllowed;
  }
  
  public function getInvalidValuesAllowed()
  {
    return $this->invalidValuesAllowed;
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


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlTablesInputsTransformationTimestampTransformation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlTablesInputsTransformationTimestampTransformation');
