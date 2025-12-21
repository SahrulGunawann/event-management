<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3RestoreToolVersionResponse extends \Google\Model
{
  protected $toolType = GoogleCloudDialogflowCxV3Tool::class;
  protected $toolDataType = '';

  
  public function setTool(GoogleCloudDialogflowCxV3Tool $tool)
  {
    $this->tool = $tool;
  }
  
  public function getTool()
  {
    return $this->tool;
  }
}


class_alias(GoogleCloudDialogflowCxV3RestoreToolVersionResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3RestoreToolVersionResponse');
