<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationPromptPromptTemplateData extends \Google\Model
{
  protected $valuesType = GoogleCloudAiplatformV1Content::class;
  protected $valuesDataType = 'map';

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationPromptPromptTemplateData::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationPromptPromptTemplateData');
