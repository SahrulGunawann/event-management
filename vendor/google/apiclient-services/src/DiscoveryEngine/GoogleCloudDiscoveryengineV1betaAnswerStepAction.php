<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswerStepAction extends \Google\Model
{
  protected $observationType = GoogleCloudDiscoveryengineV1betaAnswerStepActionObservation::class;
  protected $observationDataType = '';
  protected $searchActionType = GoogleCloudDiscoveryengineV1betaAnswerStepActionSearchAction::class;
  protected $searchActionDataType = '';

  
  public function setObservation(GoogleCloudDiscoveryengineV1betaAnswerStepActionObservation $observation)
  {
    $this->observation = $observation;
  }
  
  public function getObservation()
  {
    return $this->observation;
  }
  
  public function setSearchAction(GoogleCloudDiscoveryengineV1betaAnswerStepActionSearchAction $searchAction)
  {
    $this->searchAction = $searchAction;
  }
  
  public function getSearchAction()
  {
    return $this->searchAction;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaAnswerStepAction::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswerStepAction');
