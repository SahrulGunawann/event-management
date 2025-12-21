<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TransformationDetails extends \Google\Collection
{
  protected $collection_key = 'transformation';
  
  public $containerName;
  
  public $resourceName;
  protected $statusDetailsType = GooglePrivacyDlpV2TransformationResultStatus::class;
  protected $statusDetailsDataType = '';
  protected $transformationType = GooglePrivacyDlpV2TransformationDescription::class;
  protected $transformationDataType = 'array';
  protected $transformationLocationType = GooglePrivacyDlpV2TransformationLocation::class;
  protected $transformationLocationDataType = '';
  
  public $transformedBytes;

  
  public function setContainerName($containerName)
  {
    $this->containerName = $containerName;
  }
  
  public function getContainerName()
  {
    return $this->containerName;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setStatusDetails(GooglePrivacyDlpV2TransformationResultStatus $statusDetails)
  {
    $this->statusDetails = $statusDetails;
  }
  
  public function getStatusDetails()
  {
    return $this->statusDetails;
  }
  
  public function setTransformation($transformation)
  {
    $this->transformation = $transformation;
  }
  
  public function getTransformation()
  {
    return $this->transformation;
  }
  
  public function setTransformationLocation(GooglePrivacyDlpV2TransformationLocation $transformationLocation)
  {
    $this->transformationLocation = $transformationLocation;
  }
  
  public function getTransformationLocation()
  {
    return $this->transformationLocation;
  }
  
  public function setTransformedBytes($transformedBytes)
  {
    $this->transformedBytes = $transformedBytes;
  }
  
  public function getTransformedBytes()
  {
    return $this->transformedBytes;
  }
}


class_alias(GooglePrivacyDlpV2TransformationDetails::class, 'Google_Service_DLP_GooglePrivacyDlpV2TransformationDetails');
