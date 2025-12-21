<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Segment extends \Google\Model
{
  
  public $endIndex;
  
  public $partIndex;
  
  public $startIndex;
  
  public $text;

  
  public function setEndIndex($endIndex)
  {
    $this->endIndex = $endIndex;
  }
  
  public function getEndIndex()
  {
    return $this->endIndex;
  }
  
  public function setPartIndex($partIndex)
  {
    $this->partIndex = $partIndex;
  }
  
  public function getPartIndex()
  {
    return $this->partIndex;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudAiplatformV1Segment::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Segment');
