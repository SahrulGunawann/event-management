<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaListCustomDimensionsResponse extends \Google\Collection
{
  protected $collection_key = 'customDimensions';
  protected $customDimensionsType = GoogleAnalyticsAdminV1betaCustomDimension::class;
  protected $customDimensionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCustomDimensions($customDimensions)
  {
    $this->customDimensions = $customDimensions;
  }
  
  public function getCustomDimensions()
  {
    return $this->customDimensions;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleAnalyticsAdminV1betaListCustomDimensionsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaListCustomDimensionsResponse');
