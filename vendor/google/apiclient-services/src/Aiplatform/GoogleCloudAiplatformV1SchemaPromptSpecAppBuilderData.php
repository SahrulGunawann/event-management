<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptSpecAppBuilderData extends \Google\Collection
{
  protected $collection_key = 'linkedResources';
  
  public $codeRepositoryState;
  protected $linkedResourcesType = GoogleCloudAiplatformV1SchemaPromptSpecAppBuilderDataLinkedResource::class;
  protected $linkedResourcesDataType = 'array';

  
  public function setCodeRepositoryState($codeRepositoryState)
  {
    $this->codeRepositoryState = $codeRepositoryState;
  }
  
  public function getCodeRepositoryState()
  {
    return $this->codeRepositoryState;
  }
  
  public function setLinkedResources($linkedResources)
  {
    $this->linkedResources = $linkedResources;
  }
  
  public function getLinkedResources()
  {
    return $this->linkedResources;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptSpecAppBuilderData::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptSpecAppBuilderData');
