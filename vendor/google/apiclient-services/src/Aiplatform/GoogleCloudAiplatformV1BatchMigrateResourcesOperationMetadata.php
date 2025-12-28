<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchMigrateResourcesOperationMetadata extends \Google\Collection
{
  protected $collection_key = 'partialResults';
  protected $genericMetadataType = GoogleCloudAiplatformV1GenericOperationMetadata::class;
  protected $genericMetadataDataType = '';
  protected $partialResultsType = GoogleCloudAiplatformV1BatchMigrateResourcesOperationMetadataPartialResult::class;
  protected $partialResultsDataType = 'array';

  
  public function setGenericMetadata(GoogleCloudAiplatformV1GenericOperationMetadata $genericMetadata)
  {
    $this->genericMetadata = $genericMetadata;
  }
  
  public function getGenericMetadata()
  {
    return $this->genericMetadata;
  }
  
  public function setPartialResults($partialResults)
  {
    $this->partialResults = $partialResults;
  }
  
  public function getPartialResults()
  {
    return $this->partialResults;
  }
}


class_alias(GoogleCloudAiplatformV1BatchMigrateResourcesOperationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchMigrateResourcesOperationMetadata');
