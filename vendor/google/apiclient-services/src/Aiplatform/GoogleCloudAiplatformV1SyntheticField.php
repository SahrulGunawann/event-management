<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SyntheticField extends \Google\Model
{
  protected $contentType = GoogleCloudAiplatformV1Content::class;
  protected $contentDataType = '';
  
  public $fieldName;

  
  public function setContent(GoogleCloudAiplatformV1Content $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setFieldName($fieldName)
  {
    $this->fieldName = $fieldName;
  }
  
  public function getFieldName()
  {
    return $this->fieldName;
  }
}


class_alias(GoogleCloudAiplatformV1SyntheticField::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SyntheticField');
