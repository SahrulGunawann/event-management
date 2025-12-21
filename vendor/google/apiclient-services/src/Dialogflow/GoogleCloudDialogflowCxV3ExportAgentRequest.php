<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ExportAgentRequest extends \Google\Model
{
  
  public const DATA_FORMAT_DATA_FORMAT_UNSPECIFIED = 'DATA_FORMAT_UNSPECIFIED';
  
  public const DATA_FORMAT_BLOB = 'BLOB';
  
  public const DATA_FORMAT_JSON_PACKAGE = 'JSON_PACKAGE';
  
  public $agentUri;
  
  public $dataFormat;
  
  public $environment;
  protected $gitDestinationType = GoogleCloudDialogflowCxV3ExportAgentRequestGitDestination::class;
  protected $gitDestinationDataType = '';
  
  public $includeBigqueryExportSettings;

  
  public function setAgentUri($agentUri)
  {
    $this->agentUri = $agentUri;
  }
  
  public function getAgentUri()
  {
    return $this->agentUri;
  }
  
  public function setDataFormat($dataFormat)
  {
    $this->dataFormat = $dataFormat;
  }
  
  public function getDataFormat()
  {
    return $this->dataFormat;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setGitDestination(GoogleCloudDialogflowCxV3ExportAgentRequestGitDestination $gitDestination)
  {
    $this->gitDestination = $gitDestination;
  }
  
  public function getGitDestination()
  {
    return $this->gitDestination;
  }
  
  public function setIncludeBigqueryExportSettings($includeBigqueryExportSettings)
  {
    $this->includeBigqueryExportSettings = $includeBigqueryExportSettings;
  }
  
  public function getIncludeBigqueryExportSettings()
  {
    return $this->includeBigqueryExportSettings;
  }
}


class_alias(GoogleCloudDialogflowCxV3ExportAgentRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ExportAgentRequest');
