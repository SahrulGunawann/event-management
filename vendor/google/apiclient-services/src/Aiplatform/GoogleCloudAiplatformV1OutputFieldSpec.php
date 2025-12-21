<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1OutputFieldSpec extends \Google\Model
{
  
  public const FIELD_TYPE_FIELD_TYPE_UNSPECIFIED = 'FIELD_TYPE_UNSPECIFIED';
  
  public const FIELD_TYPE_CONTENT = 'CONTENT';
  
  public const FIELD_TYPE_TEXT = 'TEXT';
  
  public const FIELD_TYPE_IMAGE = 'IMAGE';
  
  public const FIELD_TYPE_AUDIO = 'AUDIO';
  
  public $fieldName;
  
  public $fieldType;
  
  public $guidance;

  
  public function setFieldName($fieldName)
  {
    $this->fieldName = $fieldName;
  }
  
  public function getFieldName()
  {
    return $this->fieldName;
  }
  
  public function setFieldType($fieldType)
  {
    $this->fieldType = $fieldType;
  }
  
  public function getFieldType()
  {
    return $this->fieldType;
  }
  
  public function setGuidance($guidance)
  {
    $this->guidance = $guidance;
  }
  
  public function getGuidance()
  {
    return $this->guidance;
  }
}


class_alias(GoogleCloudAiplatformV1OutputFieldSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1OutputFieldSpec');
