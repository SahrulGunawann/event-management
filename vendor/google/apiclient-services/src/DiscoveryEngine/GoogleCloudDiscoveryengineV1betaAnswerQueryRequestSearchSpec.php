<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswerQueryRequestSearchSpec extends \Google\Model
{
  protected $searchParamsType = GoogleCloudDiscoveryengineV1betaAnswerQueryRequestSearchSpecSearchParams::class;
  protected $searchParamsDataType = '';
  protected $searchResultListType = GoogleCloudDiscoveryengineV1betaAnswerQueryRequestSearchSpecSearchResultList::class;
  protected $searchResultListDataType = '';

  
  public function setSearchParams(GoogleCloudDiscoveryengineV1betaAnswerQueryRequestSearchSpecSearchParams $searchParams)
  {
    $this->searchParams = $searchParams;
  }
  
  public function getSearchParams()
  {
    return $this->searchParams;
  }
  
  public function setSearchResultList(GoogleCloudDiscoveryengineV1betaAnswerQueryRequestSearchSpecSearchResultList $searchResultList)
  {
    $this->searchResultList = $searchResultList;
  }
  
  public function getSearchResultList()
  {
    return $this->searchResultList;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaAnswerQueryRequestSearchSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswerQueryRequestSearchSpec');
