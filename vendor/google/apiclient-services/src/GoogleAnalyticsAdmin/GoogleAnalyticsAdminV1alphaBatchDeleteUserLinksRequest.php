<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaBatchDeleteUserLinksRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = GoogleAnalyticsAdminV1alphaDeleteUserLinkRequest::class;
  protected $requestsDataType = 'array';

  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaBatchDeleteUserLinksRequest::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaBatchDeleteUserLinksRequest');
