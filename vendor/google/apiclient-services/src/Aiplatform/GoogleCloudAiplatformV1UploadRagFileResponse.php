<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UploadRagFileResponse extends \Google\Model
{
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  protected $ragFileType = GoogleCloudAiplatformV1RagFile::class;
  protected $ragFileDataType = '';

  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setRagFile(GoogleCloudAiplatformV1RagFile $ragFile)
  {
    $this->ragFile = $ragFile;
  }
  
  public function getRagFile()
  {
    return $this->ragFile;
  }
}


class_alias(GoogleCloudAiplatformV1UploadRagFileResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UploadRagFileResponse');
