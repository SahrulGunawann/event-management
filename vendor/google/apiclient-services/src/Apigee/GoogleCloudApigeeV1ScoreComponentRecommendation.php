<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ScoreComponentRecommendation extends \Google\Collection
{
  protected $collection_key = 'actions';
  protected $actionsType = GoogleCloudApigeeV1ScoreComponentRecommendationAction::class;
  protected $actionsDataType = 'array';
  
  public $description;
  
  public $impact;
  
  public $title;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setImpact($impact)
  {
    $this->impact = $impact;
  }
  
  public function getImpact()
  {
    return $this->impact;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudApigeeV1ScoreComponentRecommendation::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ScoreComponentRecommendation');
