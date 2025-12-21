<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ImportTestCasesResponse extends \Google\Collection
{
  protected $collection_key = 'names';
  
  public $names;

  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ImportTestCasesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ImportTestCasesResponse');
