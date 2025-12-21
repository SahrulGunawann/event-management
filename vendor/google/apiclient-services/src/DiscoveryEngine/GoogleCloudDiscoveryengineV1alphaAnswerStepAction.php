<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAnswerStepAction extends \Google\Model
{
  protected $observationType = GoogleCloudDiscoveryengineV1alphaAnswerStepActionObservation::class;
  protected $observationDataType = '';
  protected $searchActionType = GoogleCloudDiscoveryengineV1alphaAnswerStepActionSearchAction::class;
  protected $searchActionDataType = '';

  
  public function setObservation(GoogleCloudDiscoveryengineV1alphaAnswerStepActionObservation $observation)
  {
    $this->observation = $observation;
  }
  
  public function getObservation()
  {
    return $this->observation;
  }
  
  public function setSearchAction(GoogleCloudDiscoveryengineV1alphaAnswerStepActionSearchAction $searchAction)
  {
    $this->searchAction = $searchAction;
  }
  
  public function getSearchAction()
  {
    return $this->searchAction;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAnswerStepAction::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAnswerStepAction');
