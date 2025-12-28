<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerStepAction extends \Google\Model
{
  protected $observationType = GoogleCloudDiscoveryengineV1AnswerStepActionObservation::class;
  protected $observationDataType = '';
  protected $searchActionType = GoogleCloudDiscoveryengineV1AnswerStepActionSearchAction::class;
  protected $searchActionDataType = '';

  
  public function setObservation(GoogleCloudDiscoveryengineV1AnswerStepActionObservation $observation)
  {
    $this->observation = $observation;
  }
  
  public function getObservation()
  {
    return $this->observation;
  }
  
  public function setSearchAction(GoogleCloudDiscoveryengineV1AnswerStepActionSearchAction $searchAction)
  {
    $this->searchAction = $searchAction;
  }
  
  public function getSearchAction()
  {
    return $this->searchAction;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AnswerStepAction::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerStepAction');
