<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReadTensorboardSizeResponse extends \Google\Model
{
  
  public $storageSizeByte;

  
  public function setStorageSizeByte($storageSizeByte)
  {
    $this->storageSizeByte = $storageSizeByte;
  }
  
  public function getStorageSizeByte()
  {
    return $this->storageSizeByte;
  }
}


class_alias(GoogleCloudAiplatformV1ReadTensorboardSizeResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReadTensorboardSizeResponse');
