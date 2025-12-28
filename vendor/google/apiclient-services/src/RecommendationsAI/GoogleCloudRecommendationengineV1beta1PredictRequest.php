<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1PredictRequest extends \Google\Model
{
  
  public $dryRun;
  
  public $filter;
  
  public $labels;
  
  public $pageSize;
  
  public $pageToken;
  
  public $params;
  protected $userEventType = GoogleCloudRecommendationengineV1beta1UserEvent::class;
  protected $userEventDataType = '';

  
  public function setDryRun($dryRun)
  {
    $this->dryRun = $dryRun;
  }
  
  public function getDryRun()
  {
    return $this->dryRun;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setUserEvent(GoogleCloudRecommendationengineV1beta1UserEvent $userEvent)
  {
    $this->userEvent = $userEvent;
  }
  
  public function getUserEvent()
  {
    return $this->userEvent;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1PredictRequest::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1PredictRequest');
