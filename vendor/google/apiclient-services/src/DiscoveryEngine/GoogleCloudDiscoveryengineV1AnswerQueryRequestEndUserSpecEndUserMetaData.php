<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerQueryRequestEndUserSpecEndUserMetaData extends \Google\Model
{
  protected $chunkInfoType = GoogleCloudDiscoveryengineV1AnswerQueryRequestEndUserSpecEndUserMetaDataChunkInfo::class;
  protected $chunkInfoDataType = '';

  
  public function setChunkInfo(GoogleCloudDiscoveryengineV1AnswerQueryRequestEndUserSpecEndUserMetaDataChunkInfo $chunkInfo)
  {
    $this->chunkInfo = $chunkInfo;
  }
  
  public function getChunkInfo()
  {
    return $this->chunkInfo;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AnswerQueryRequestEndUserSpecEndUserMetaData::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerQueryRequestEndUserSpecEndUserMetaData');
