<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ToolDataStoreTool extends \Google\Collection
{
  protected $collection_key = 'dataStoreConnections';
  protected $dataStoreConnectionsType = GoogleCloudDialogflowCxV3DataStoreConnection::class;
  protected $dataStoreConnectionsDataType = 'array';
  protected $fallbackPromptType = GoogleCloudDialogflowCxV3ToolDataStoreToolFallbackPrompt::class;
  protected $fallbackPromptDataType = '';

  
  public function setDataStoreConnections($dataStoreConnections)
  {
    $this->dataStoreConnections = $dataStoreConnections;
  }
  
  public function getDataStoreConnections()
  {
    return $this->dataStoreConnections;
  }
  
  public function setFallbackPrompt(GoogleCloudDialogflowCxV3ToolDataStoreToolFallbackPrompt $fallbackPrompt)
  {
    $this->fallbackPrompt = $fallbackPrompt;
  }
  
  public function getFallbackPrompt()
  {
    return $this->fallbackPrompt;
  }
}


class_alias(GoogleCloudDialogflowCxV3ToolDataStoreTool::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ToolDataStoreTool');
