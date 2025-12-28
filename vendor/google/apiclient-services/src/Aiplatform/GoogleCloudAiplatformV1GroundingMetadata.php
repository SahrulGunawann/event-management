<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GroundingMetadata extends \Google\Collection
{
  protected $collection_key = 'webSearchQueries';
  
  public $googleMapsWidgetContextToken;
  protected $groundingChunksType = GoogleCloudAiplatformV1GroundingChunk::class;
  protected $groundingChunksDataType = 'array';
  protected $groundingSupportsType = GoogleCloudAiplatformV1GroundingSupport::class;
  protected $groundingSupportsDataType = 'array';
  protected $retrievalMetadataType = GoogleCloudAiplatformV1RetrievalMetadata::class;
  protected $retrievalMetadataDataType = '';
  protected $searchEntryPointType = GoogleCloudAiplatformV1SearchEntryPoint::class;
  protected $searchEntryPointDataType = '';
  protected $sourceFlaggingUrisType = GoogleCloudAiplatformV1GroundingMetadataSourceFlaggingUri::class;
  protected $sourceFlaggingUrisDataType = 'array';
  
  public $webSearchQueries;

  
  public function setGoogleMapsWidgetContextToken($googleMapsWidgetContextToken)
  {
    $this->googleMapsWidgetContextToken = $googleMapsWidgetContextToken;
  }
  
  public function getGoogleMapsWidgetContextToken()
  {
    return $this->googleMapsWidgetContextToken;
  }
  
  public function setGroundingChunks($groundingChunks)
  {
    $this->groundingChunks = $groundingChunks;
  }
  
  public function getGroundingChunks()
  {
    return $this->groundingChunks;
  }
  
  public function setGroundingSupports($groundingSupports)
  {
    $this->groundingSupports = $groundingSupports;
  }
  
  public function getGroundingSupports()
  {
    return $this->groundingSupports;
  }
  
  public function setRetrievalMetadata(GoogleCloudAiplatformV1RetrievalMetadata $retrievalMetadata)
  {
    $this->retrievalMetadata = $retrievalMetadata;
  }
  
  public function getRetrievalMetadata()
  {
    return $this->retrievalMetadata;
  }
  
  public function setSearchEntryPoint(GoogleCloudAiplatformV1SearchEntryPoint $searchEntryPoint)
  {
    $this->searchEntryPoint = $searchEntryPoint;
  }
  
  public function getSearchEntryPoint()
  {
    return $this->searchEntryPoint;
  }
  
  public function setSourceFlaggingUris($sourceFlaggingUris)
  {
    $this->sourceFlaggingUris = $sourceFlaggingUris;
  }
  
  public function getSourceFlaggingUris()
  {
    return $this->sourceFlaggingUris;
  }
  
  public function setWebSearchQueries($webSearchQueries)
  {
    $this->webSearchQueries = $webSearchQueries;
  }
  
  public function getWebSearchQueries()
  {
    return $this->webSearchQueries;
  }
}


class_alias(GoogleCloudAiplatformV1GroundingMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GroundingMetadata');
