<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ExportFlowRequest extends \Google\Model
{
  
  public $flowUri;
  
  public $includeReferencedFlows;

  
  public function setFlowUri($flowUri)
  {
    $this->flowUri = $flowUri;
  }
  
  public function getFlowUri()
  {
    return $this->flowUri;
  }
  
  public function setIncludeReferencedFlows($includeReferencedFlows)
  {
    $this->includeReferencedFlows = $includeReferencedFlows;
  }
  
  public function getIncludeReferencedFlows()
  {
    return $this->includeReferencedFlows;
  }
}


class_alias(GoogleCloudDialogflowCxV3ExportFlowRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ExportFlowRequest');
