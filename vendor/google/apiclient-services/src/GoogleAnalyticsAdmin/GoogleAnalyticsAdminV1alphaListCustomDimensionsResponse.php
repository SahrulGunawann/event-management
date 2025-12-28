<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaListCustomDimensionsResponse extends \Google\Collection
{
  protected $collection_key = 'customDimensions';
  protected $customDimensionsType = GoogleAnalyticsAdminV1alphaCustomDimension::class;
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


class_alias(GoogleAnalyticsAdminV1alphaListCustomDimensionsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaListCustomDimensionsResponse');
