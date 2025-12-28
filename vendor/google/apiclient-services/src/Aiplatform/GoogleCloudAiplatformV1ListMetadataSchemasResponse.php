<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListMetadataSchemasResponse extends \Google\Collection
{
  protected $collection_key = 'metadataSchemas';
  protected $metadataSchemasType = GoogleCloudAiplatformV1MetadataSchema::class;
  protected $metadataSchemasDataType = 'array';
  
  public $nextPageToken;

  
  public function setMetadataSchemas($metadataSchemas)
  {
    $this->metadataSchemas = $metadataSchemas;
  }
  
  public function getMetadataSchemas()
  {
    return $this->metadataSchemas;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudAiplatformV1ListMetadataSchemasResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListMetadataSchemasResponse');
