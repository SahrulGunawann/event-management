<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FunctionResponseBlob extends \Google\Model
{
  
  public $data;
  
  public $displayName;
  
  public $mimeType;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
}


class_alias(GoogleCloudAiplatformV1FunctionResponseBlob::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FunctionResponseBlob');
