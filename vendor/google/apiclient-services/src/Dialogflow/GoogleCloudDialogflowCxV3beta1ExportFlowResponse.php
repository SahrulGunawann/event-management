<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ExportFlowResponse extends \Google\Model
{
  
  public $flowContent;
  
  public $flowUri;

  
  public function setFlowContent($flowContent)
  {
    $this->flowContent = $flowContent;
  }
  
  public function getFlowContent()
  {
    return $this->flowContent;
  }
  
  public function setFlowUri($flowUri)
  {
    $this->flowUri = $flowUri;
  }
  
  public function getFlowUri()
  {
    return $this->flowUri;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ExportFlowResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ExportFlowResponse');
