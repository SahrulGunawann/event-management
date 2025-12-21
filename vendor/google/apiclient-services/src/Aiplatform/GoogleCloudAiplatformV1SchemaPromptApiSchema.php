<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptApiSchema extends \Google\Collection
{
  protected $collection_key = 'executions';
  
  public $apiSchemaVersion;
  protected $executionsType = GoogleCloudAiplatformV1SchemaPromptInstancePromptExecution::class;
  protected $executionsDataType = 'array';
  protected $multimodalPromptType = GoogleCloudAiplatformV1SchemaPromptSpecMultimodalPrompt::class;
  protected $multimodalPromptDataType = '';
  protected $structuredPromptType = GoogleCloudAiplatformV1SchemaPromptSpecStructuredPrompt::class;
  protected $structuredPromptDataType = '';
  protected $translationPromptType = GoogleCloudAiplatformV1SchemaPromptSpecTranslationPrompt::class;
  protected $translationPromptDataType = '';

  
  public function setApiSchemaVersion($apiSchemaVersion)
  {
    $this->apiSchemaVersion = $apiSchemaVersion;
  }
  
  public function getApiSchemaVersion()
  {
    return $this->apiSchemaVersion;
  }
  
  public function setExecutions($executions)
  {
    $this->executions = $executions;
  }
  
  public function getExecutions()
  {
    return $this->executions;
  }
  
  public function setMultimodalPrompt(GoogleCloudAiplatformV1SchemaPromptSpecMultimodalPrompt $multimodalPrompt)
  {
    $this->multimodalPrompt = $multimodalPrompt;
  }
  
  public function getMultimodalPrompt()
  {
    return $this->multimodalPrompt;
  }
  
  public function setStructuredPrompt(GoogleCloudAiplatformV1SchemaPromptSpecStructuredPrompt $structuredPrompt)
  {
    $this->structuredPrompt = $structuredPrompt;
  }
  
  public function getStructuredPrompt()
  {
    return $this->structuredPrompt;
  }
  
  public function setTranslationPrompt(GoogleCloudAiplatformV1SchemaPromptSpecTranslationPrompt $translationPrompt)
  {
    $this->translationPrompt = $translationPrompt;
  }
  
  public function getTranslationPrompt()
  {
    return $this->translationPrompt;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptApiSchema::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptApiSchema');
