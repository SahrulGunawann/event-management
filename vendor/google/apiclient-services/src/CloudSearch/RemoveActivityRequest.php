<?php


namespace Google\Service\CloudSearch;

class RemoveActivityRequest extends \Google\Model
{
  protected $requestOptionsType = RequestOptions::class;
  protected $requestOptionsDataType = '';
  protected $userActivityType = UserActivity::class;
  protected $userActivityDataType = '';

  
  public function setRequestOptions(RequestOptions $requestOptions)
  {
    $this->requestOptions = $requestOptions;
  }
  
  public function getRequestOptions()
  {
    return $this->requestOptions;
  }
  
  public function setUserActivity(UserActivity $userActivity)
  {
    $this->userActivity = $userActivity;
  }
  
  public function getUserActivity()
  {
    return $this->userActivity;
  }
}


class_alias(RemoveActivityRequest::class, 'Google_Service_CloudSearch_RemoveActivityRequest');
