<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3MatchIntentRequest extends \Google\Model
{
  
  public $persistParameterChanges;
  protected $queryInputType = GoogleCloudDialogflowCxV3QueryInput::class;
  protected $queryInputDataType = '';
  protected $queryParamsType = GoogleCloudDialogflowCxV3QueryParameters::class;
  protected $queryParamsDataType = '';

  
  public function setPersistParameterChanges($persistParameterChanges)
  {
    $this->persistParameterChanges = $persistParameterChanges;
  }
  
  public function getPersistParameterChanges()
  {
    return $this->persistParameterChanges;
  }
  
  public function setQueryInput(GoogleCloudDialogflowCxV3QueryInput $queryInput)
  {
    $this->queryInput = $queryInput;
  }
  
  public function getQueryInput()
  {
    return $this->queryInput;
  }
  
  public function setQueryParams(GoogleCloudDialogflowCxV3QueryParameters $queryParams)
  {
    $this->queryParams = $queryParams;
  }
  
  public function getQueryParams()
  {
    return $this->queryParams;
  }
}


class_alias(GoogleCloudDialogflowCxV3MatchIntentRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3MatchIntentRequest');
