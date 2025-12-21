<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1IngestConversationsRequestGcsSource extends \Google\Collection
{
  
  public const BUCKET_OBJECT_TYPE_BUCKET_OBJECT_TYPE_UNSPECIFIED = 'BUCKET_OBJECT_TYPE_UNSPECIFIED';
  
  public const BUCKET_OBJECT_TYPE_TRANSCRIPT = 'TRANSCRIPT';
  
  public const BUCKET_OBJECT_TYPE_AUDIO = 'AUDIO';
  protected $collection_key = 'customMetadataKeys';
  
  public $audioBucketUri;
  
  public $bucketObjectType;
  
  public $bucketUri;
  
  public $customMetadataKeys;
  
  public $metadataBucketUri;
  
  public $transcriptBucketUri;

  
  public function setAudioBucketUri($audioBucketUri)
  {
    $this->audioBucketUri = $audioBucketUri;
  }
  
  public function getAudioBucketUri()
  {
    return $this->audioBucketUri;
  }
  
  public function setBucketObjectType($bucketObjectType)
  {
    $this->bucketObjectType = $bucketObjectType;
  }
  
  public function getBucketObjectType()
  {
    return $this->bucketObjectType;
  }
  
  public function setBucketUri($bucketUri)
  {
    $this->bucketUri = $bucketUri;
  }
  
  public function getBucketUri()
  {
    return $this->bucketUri;
  }
  
  public function setCustomMetadataKeys($customMetadataKeys)
  {
    $this->customMetadataKeys = $customMetadataKeys;
  }
  
  public function getCustomMetadataKeys()
  {
    return $this->customMetadataKeys;
  }
  
  public function setMetadataBucketUri($metadataBucketUri)
  {
    $this->metadataBucketUri = $metadataBucketUri;
  }
  
  public function getMetadataBucketUri()
  {
    return $this->metadataBucketUri;
  }
  
  public function setTranscriptBucketUri($transcriptBucketUri)
  {
    $this->transcriptBucketUri = $transcriptBucketUri;
  }
  
  public function getTranscriptBucketUri()
  {
    return $this->transcriptBucketUri;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1IngestConversationsRequestGcsSource::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1IngestConversationsRequestGcsSource');
