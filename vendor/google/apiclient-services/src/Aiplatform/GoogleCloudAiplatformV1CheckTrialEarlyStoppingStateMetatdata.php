<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CheckTrialEarlyStoppingStateMetatdata extends \Google\Model
{
  protected $genericMetadataType = GoogleCloudAiplatformV1GenericOperationMetadata::class;
  protected $genericMetadataDataType = '';
  
  public $study;
  
  public $trial;

  
  public function setGenericMetadata(GoogleCloudAiplatformV1GenericOperationMetadata $genericMetadata)
  {
    $this->genericMetadata = $genericMetadata;
  }
  
  public function getGenericMetadata()
  {
    return $this->genericMetadata;
  }
  
  public function setStudy($study)
  {
    $this->study = $study;
  }
  
  public function getStudy()
  {
    return $this->study;
  }
  
  public function setTrial($trial)
  {
    $this->trial = $trial;
  }
  
  public function getTrial()
  {
    return $this->trial;
  }
}


class_alias(GoogleCloudAiplatformV1CheckTrialEarlyStoppingStateMetatdata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CheckTrialEarlyStoppingStateMetatdata');
