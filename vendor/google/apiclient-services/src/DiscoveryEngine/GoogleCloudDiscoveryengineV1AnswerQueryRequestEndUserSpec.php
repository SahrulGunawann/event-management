<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerQueryRequestEndUserSpec extends \Google\Collection
{
  protected $collection_key = 'endUserMetadata';
  protected $endUserMetadataType = GoogleCloudDiscoveryengineV1AnswerQueryRequestEndUserSpecEndUserMetaData::class;
  protected $endUserMetadataDataType = 'array';

  
  public function setEndUserMetadata($endUserMetadata)
  {
    $this->endUserMetadata = $endUserMetadata;
  }
  
  public function getEndUserMetadata()
  {
    return $this->endUserMetadata;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AnswerQueryRequestEndUserSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerQueryRequestEndUserSpec');
