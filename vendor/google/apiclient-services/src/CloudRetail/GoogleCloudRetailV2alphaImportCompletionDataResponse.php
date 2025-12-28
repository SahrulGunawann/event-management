<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaImportCompletionDataResponse extends \Google\Collection
{
  protected $collection_key = 'errorSamples';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';

  
  public function setErrorSamples($errorSamples)
  {
    $this->errorSamples = $errorSamples;
  }
  
  public function getErrorSamples()
  {
    return $this->errorSamples;
  }
}


class_alias(GoogleCloudRetailV2alphaImportCompletionDataResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaImportCompletionDataResponse');
