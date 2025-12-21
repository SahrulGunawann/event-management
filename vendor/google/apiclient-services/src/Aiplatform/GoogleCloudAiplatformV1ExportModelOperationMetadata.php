<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportModelOperationMetadata extends \Google\Model
{
  protected $genericMetadataType = GoogleCloudAiplatformV1GenericOperationMetadata::class;
  protected $genericMetadataDataType = '';
  protected $outputInfoType = GoogleCloudAiplatformV1ExportModelOperationMetadataOutputInfo::class;
  protected $outputInfoDataType = '';

  
  public function setGenericMetadata(GoogleCloudAiplatformV1GenericOperationMetadata $genericMetadata)
  {
    $this->genericMetadata = $genericMetadata;
  }
  
  public function getGenericMetadata()
  {
    return $this->genericMetadata;
  }
  
  public function setOutputInfo(GoogleCloudAiplatformV1ExportModelOperationMetadataOutputInfo $outputInfo)
  {
    $this->outputInfo = $outputInfo;
  }
  
  public function getOutputInfo()
  {
    return $this->outputInfo;
  }
}


class_alias(GoogleCloudAiplatformV1ExportModelOperationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportModelOperationMetadata');
