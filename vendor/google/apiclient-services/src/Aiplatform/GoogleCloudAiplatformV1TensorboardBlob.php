<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TensorboardBlob extends \Google\Model
{
  
  public $data;
  
  public $id;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(GoogleCloudAiplatformV1TensorboardBlob::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TensorboardBlob');
