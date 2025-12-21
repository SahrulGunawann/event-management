<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ImportDocumentsResponse extends \Google\Collection
{
  protected $collection_key = 'warnings';
  protected $warningsType = GoogleRpcStatus::class;
  protected $warningsDataType = 'array';

  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ImportDocumentsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ImportDocumentsResponse');
