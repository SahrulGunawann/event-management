<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerQueryRequestSearchSpec extends \Google\Model
{
  protected $searchParamsType = GoogleCloudDiscoveryengineV1AnswerQueryRequestSearchSpecSearchParams::class;
  protected $searchParamsDataType = '';
  protected $searchResultListType = GoogleCloudDiscoveryengineV1AnswerQueryRequestSearchSpecSearchResultList::class;
  protected $searchResultListDataType = '';

  
  public function setSearchParams(GoogleCloudDiscoveryengineV1AnswerQueryRequestSearchSpecSearchParams $searchParams)
  {
    $this->searchParams = $searchParams;
  }
  
  public function getSearchParams()
  {
    return $this->searchParams;
  }
  
  public function setSearchResultList(GoogleCloudDiscoveryengineV1AnswerQueryRequestSearchSpecSearchResultList $searchResultList)
  {
    $this->searchResultList = $searchResultList;
  }
  
  public function getSearchResultList()
  {
    return $this->searchResultList;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AnswerQueryRequestSearchSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerQueryRequestSearchSpec');
