<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReadTensorboardBlobDataResponse extends \Google\Collection
{
  protected $collection_key = 'blobs';
  protected $blobsType = GoogleCloudAiplatformV1TensorboardBlob::class;
  protected $blobsDataType = 'array';

  
  public function setBlobs($blobs)
  {
    $this->blobs = $blobs;
  }
  
  public function getBlobs()
  {
    return $this->blobs;
  }
}


class_alias(GoogleCloudAiplatformV1ReadTensorboardBlobDataResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReadTensorboardBlobDataResponse');
