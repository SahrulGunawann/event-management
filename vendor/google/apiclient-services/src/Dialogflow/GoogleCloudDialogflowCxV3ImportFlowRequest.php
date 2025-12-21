<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ImportFlowRequest extends \Google\Model
{
  
  public const IMPORT_OPTION_IMPORT_OPTION_UNSPECIFIED = 'IMPORT_OPTION_UNSPECIFIED';
  
  public const IMPORT_OPTION_KEEP = 'KEEP';
  
  public const IMPORT_OPTION_FALLBACK = 'FALLBACK';
  
  public $flowContent;
  protected $flowImportStrategyType = GoogleCloudDialogflowCxV3FlowImportStrategy::class;
  protected $flowImportStrategyDataType = '';
  
  public $flowUri;
  
  public $importOption;

  
  public function setFlowContent($flowContent)
  {
    $this->flowContent = $flowContent;
  }
  
  public function getFlowContent()
  {
    return $this->flowContent;
  }
  
  public function setFlowImportStrategy(GoogleCloudDialogflowCxV3FlowImportStrategy $flowImportStrategy)
  {
    $this->flowImportStrategy = $flowImportStrategy;
  }
  
  public function getFlowImportStrategy()
  {
    return $this->flowImportStrategy;
  }
  
  public function setFlowUri($flowUri)
  {
    $this->flowUri = $flowUri;
  }
  
  public function getFlowUri()
  {
    return $this->flowUri;
  }
  
  public function setImportOption($importOption)
  {
    $this->importOption = $importOption;
  }
  
  public function getImportOption()
  {
    return $this->importOption;
  }
}


class_alias(GoogleCloudDialogflowCxV3ImportFlowRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ImportFlowRequest');
