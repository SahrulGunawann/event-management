<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaBatchCreateUserLinksRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  
  public $notifyNewUsers;
  protected $requestsType = GoogleAnalyticsAdminV1alphaCreateUserLinkRequest::class;
  protected $requestsDataType = 'array';

  
  public function setNotifyNewUsers($notifyNewUsers)
  {
    $this->notifyNewUsers = $notifyNewUsers;
  }
  
  public function getNotifyNewUsers()
  {
    return $this->notifyNewUsers;
  }
  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaBatchCreateUserLinksRequest::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaBatchCreateUserLinksRequest');
