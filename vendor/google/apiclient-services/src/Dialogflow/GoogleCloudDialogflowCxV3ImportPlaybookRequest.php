<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ImportPlaybookRequest extends \Google\Model
{
  protected $importStrategyType = GoogleCloudDialogflowCxV3PlaybookImportStrategy::class;
  protected $importStrategyDataType = '';
  
  public $playbookContent;
  
  public $playbookUri;

  
  public function setImportStrategy(GoogleCloudDialogflowCxV3PlaybookImportStrategy $importStrategy)
  {
    $this->importStrategy = $importStrategy;
  }
  
  public function getImportStrategy()
  {
    return $this->importStrategy;
  }
  
  public function setPlaybookContent($playbookContent)
  {
    $this->playbookContent = $playbookContent;
  }
  
  public function getPlaybookContent()
  {
    return $this->playbookContent;
  }
  
  public function setPlaybookUri($playbookUri)
  {
    $this->playbookUri = $playbookUri;
  }
  
  public function getPlaybookUri()
  {
    return $this->playbookUri;
  }
}


class_alias(GoogleCloudDialogflowCxV3ImportPlaybookRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ImportPlaybookRequest');
