<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1FaceRecognitionResult extends \Google\Model
{
  protected $celebrityType = GoogleCloudVisionV1p4beta1Celebrity::class;
  protected $celebrityDataType = '';
  
  public $confidence;

  
  public function setCelebrity(GoogleCloudVisionV1p4beta1Celebrity $celebrity)
  {
    $this->celebrity = $celebrity;
  }
  
  public function getCelebrity()
  {
    return $this->celebrity;
  }
  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
}


class_alias(GoogleCloudVisionV1p4beta1FaceRecognitionResult::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1FaceRecognitionResult');
