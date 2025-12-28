<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionWindowConfig extends \Google\Model
{
  
  public $column;
  
  public $maxCount;
  
  public $strideLength;

  
  public function setColumn($column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
  }
  
  public function setMaxCount($maxCount)
  {
    $this->maxCount = $maxCount;
  }
  
  public function getMaxCount()
  {
    return $this->maxCount;
  }
  
  public function setStrideLength($strideLength)
  {
    $this->strideLength = $strideLength;
  }
  
  public function getStrideLength()
  {
    return $this->strideLength;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionWindowConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionWindowConfig');
