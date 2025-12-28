<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlTablesInputsTransformationNumericTransformation extends \Google\Model
{
  
  public $columnName;
  
  public $invalidValuesAllowed;

  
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
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlTablesInputsTransformationNumericTransformation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlTablesInputsTransformationNumericTransformation');
