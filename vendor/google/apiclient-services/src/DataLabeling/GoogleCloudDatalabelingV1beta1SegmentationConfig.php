<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1SegmentationConfig extends \Google\Model
{
  
  public $annotationSpecSet;
  
  public $instructionMessage;

  
  public function setAnnotationSpecSet($annotationSpecSet)
  {
    $this->annotationSpecSet = $annotationSpecSet;
  }
  
  public function getAnnotationSpecSet()
  {
    return $this->annotationSpecSet;
  }
  
  public function setInstructionMessage($instructionMessage)
  {
    $this->instructionMessage = $instructionMessage;
  }
  
  public function getInstructionMessage()
  {
    return $this->instructionMessage;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1SegmentationConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1SegmentationConfig');
