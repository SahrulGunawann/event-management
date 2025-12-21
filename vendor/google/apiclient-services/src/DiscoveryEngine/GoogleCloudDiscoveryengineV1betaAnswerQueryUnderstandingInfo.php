<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswerQueryUnderstandingInfo extends \Google\Collection
{
  protected $collection_key = 'queryClassificationInfo';
  protected $queryClassificationInfoType = GoogleCloudDiscoveryengineV1betaAnswerQueryUnderstandingInfoQueryClassificationInfo::class;
  protected $queryClassificationInfoDataType = 'array';

  
  public function setQueryClassificationInfo($queryClassificationInfo)
  {
    $this->queryClassificationInfo = $queryClassificationInfo;
  }
  
  public function getQueryClassificationInfo()
  {
    return $this->queryClassificationInfo;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaAnswerQueryUnderstandingInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswerQueryUnderstandingInfo');
