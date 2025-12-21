<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSource extends \Google\Model
{
  protected $enterpriseWebRetrievalSourceType = GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceEnterpriseWebRetrievalSource::class;
  protected $enterpriseWebRetrievalSourceDataType = '';
  protected $googleSearchSourceType = GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceGoogleSearchSource::class;
  protected $googleSearchSourceDataType = '';
  protected $inlineSourceType = GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceInlineSource::class;
  protected $inlineSourceDataType = '';
  protected $searchSourceType = GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceSearchSource::class;
  protected $searchSourceDataType = '';

  
  public function setEnterpriseWebRetrievalSource(GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceEnterpriseWebRetrievalSource $enterpriseWebRetrievalSource)
  {
    $this->enterpriseWebRetrievalSource = $enterpriseWebRetrievalSource;
  }
  
  public function getEnterpriseWebRetrievalSource()
  {
    return $this->enterpriseWebRetrievalSource;
  }
  
  public function setGoogleSearchSource(GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceGoogleSearchSource $googleSearchSource)
  {
    $this->googleSearchSource = $googleSearchSource;
  }
  
  public function getGoogleSearchSource()
  {
    return $this->googleSearchSource;
  }
  
  public function setInlineSource(GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceInlineSource $inlineSource)
  {
    $this->inlineSource = $inlineSource;
  }
  
  public function getInlineSource()
  {
    return $this->inlineSource;
  }
  
  public function setSearchSource(GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceSearchSource $searchSource)
  {
    $this->searchSource = $searchSource;
  }
  
  public function getSearchSource()
  {
    return $this->searchSource;
  }
}


class_alias(GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSource');
