<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAnswerBlobAttachment extends \Google\Model
{
  
  public const ATTRIBUTION_TYPE_ATTRIBUTION_TYPE_UNSPECIFIED = 'ATTRIBUTION_TYPE_UNSPECIFIED';
  
  public const ATTRIBUTION_TYPE_CORPUS = 'CORPUS';
  
  public const ATTRIBUTION_TYPE_GENERATED = 'GENERATED';
  
  public $attributionType;
  protected $dataType = GoogleCloudDiscoveryengineV1alphaAnswerBlobAttachmentBlob::class;
  protected $dataDataType = '';

  
  public function setAttributionType($attributionType)
  {
    $this->attributionType = $attributionType;
  }
  
  public function getAttributionType()
  {
    return $this->attributionType;
  }
  
  public function setData(GoogleCloudDiscoveryengineV1alphaAnswerBlobAttachmentBlob $data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAnswerBlobAttachment::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAnswerBlobAttachment');
