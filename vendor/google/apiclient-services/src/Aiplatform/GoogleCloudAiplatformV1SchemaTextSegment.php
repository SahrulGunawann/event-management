<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTextSegment extends \Google\Model
{
  
  public $content;
  
  public $endOffset;
  
  public $startOffset;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setEndOffset($endOffset)
  {
    $this->endOffset = $endOffset;
  }
  
  public function getEndOffset()
  {
    return $this->endOffset;
  }
  
  public function setStartOffset($startOffset)
  {
    $this->startOffset = $startOffset;
  }
  
  public function getStartOffset()
  {
    return $this->startOffset;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTextSegment::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTextSegment');
