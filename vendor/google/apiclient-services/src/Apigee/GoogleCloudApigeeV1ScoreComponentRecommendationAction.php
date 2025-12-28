<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ScoreComponentRecommendationAction extends \Google\Model
{
  protected $actionContextType = GoogleCloudApigeeV1ScoreComponentRecommendationActionActionContext::class;
  protected $actionContextDataType = '';
  
  public $description;

  
  public function setActionContext(GoogleCloudApigeeV1ScoreComponentRecommendationActionActionContext $actionContext)
  {
    $this->actionContext = $actionContext;
  }
  
  public function getActionContext()
  {
    return $this->actionContext;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(GoogleCloudApigeeV1ScoreComponentRecommendationAction::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ScoreComponentRecommendationAction');
