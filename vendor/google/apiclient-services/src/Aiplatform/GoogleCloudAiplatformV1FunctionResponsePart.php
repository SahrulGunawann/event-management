<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FunctionResponsePart extends \Google\Model
{
  protected $fileDataType = GoogleCloudAiplatformV1FunctionResponseFileData::class;
  protected $fileDataDataType = '';
  protected $inlineDataType = GoogleCloudAiplatformV1FunctionResponseBlob::class;
  protected $inlineDataDataType = '';

  
  public function setFileData(GoogleCloudAiplatformV1FunctionResponseFileData $fileData)
  {
    $this->fileData = $fileData;
  }
  
  public function getFileData()
  {
    return $this->fileData;
  }
  
  public function setInlineData(GoogleCloudAiplatformV1FunctionResponseBlob $inlineData)
  {
    $this->inlineData = $inlineData;
  }
  
  public function getInlineData()
  {
    return $this->inlineData;
  }
}


class_alias(GoogleCloudAiplatformV1FunctionResponsePart::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FunctionResponsePart');
