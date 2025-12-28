<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerQueryUnderstandingInfo extends \Google\Collection
{
  protected $collection_key = 'queryClassificationInfo';
  protected $queryClassificationInfoType = GoogleCloudDiscoveryengineV1AnswerQueryUnderstandingInfoQueryClassificationInfo::class;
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


class_alias(GoogleCloudDiscoveryengineV1AnswerQueryUnderstandingInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerQueryUnderstandingInfo');
