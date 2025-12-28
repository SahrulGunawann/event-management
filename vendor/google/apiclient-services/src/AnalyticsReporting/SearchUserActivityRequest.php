<?php


namespace Google\Service\AnalyticsReporting;

class SearchUserActivityRequest extends \Google\Collection
{
  protected $collection_key = 'activityTypes';
  
  public $activityTypes;
  protected $dateRangeType = DateRange::class;
  protected $dateRangeDataType = '';
  
  public $pageSize;
  
  public $pageToken;
  protected $userType = User::class;
  protected $userDataType = '';
  
  public $viewId;

  
  public function setActivityTypes($activityTypes)
  {
    $this->activityTypes = $activityTypes;
  }
  
  public function getActivityTypes()
  {
    return $this->activityTypes;
  }
  
  public function setDateRange(DateRange $dateRange)
  {
    $this->dateRange = $dateRange;
  }
  
  public function getDateRange()
  {
    return $this->dateRange;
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
  
  public function setUser(User $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
  
  public function setViewId($viewId)
  {
    $this->viewId = $viewId;
  }
  
  public function getViewId()
  {
    return $this->viewId;
  }
}


class_alias(SearchUserActivityRequest::class, 'Google_Service_AnalyticsReporting_SearchUserActivityRequest');
