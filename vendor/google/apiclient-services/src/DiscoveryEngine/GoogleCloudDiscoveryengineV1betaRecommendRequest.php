<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaRecommendRequest extends \Google\Model
{
  
  public $filter;
  
  public $pageSize;
  
  public $params;
  protected $userEventType = GoogleCloudDiscoveryengineV1betaUserEvent::class;
  protected $userEventDataType = '';
  
  public $userLabels;
  
  public $validateOnly;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setUserEvent(GoogleCloudDiscoveryengineV1betaUserEvent $userEvent)
  {
    $this->userEvent = $userEvent;
  }
  
  public function getUserEvent()
  {
    return $this->userEvent;
  }
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaRecommendRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaRecommendRequest');
