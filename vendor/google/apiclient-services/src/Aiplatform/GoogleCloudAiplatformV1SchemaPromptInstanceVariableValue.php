<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptInstanceVariableValue extends \Google\Model
{
  protected $partListType = GoogleCloudAiplatformV1SchemaPromptSpecPartList::class;
  protected $partListDataType = '';

  
  public function setPartList(GoogleCloudAiplatformV1SchemaPromptSpecPartList $partList)
  {
    $this->partList = $partList;
  }
  
  public function getPartList()
  {
    return $this->partList;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptInstanceVariableValue::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptInstanceVariableValue');
