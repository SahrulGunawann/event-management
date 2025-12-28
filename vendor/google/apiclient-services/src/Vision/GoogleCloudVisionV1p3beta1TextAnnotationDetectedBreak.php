<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p3beta1TextAnnotationDetectedBreak extends \Google\Model
{
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_SPACE = 'SPACE';
  
  public const TYPE_SURE_SPACE = 'SURE_SPACE';
  
  public const TYPE_EOL_SURE_SPACE = 'EOL_SURE_SPACE';
  
  public const TYPE_HYPHEN = 'HYPHEN';
  
  public const TYPE_LINE_BREAK = 'LINE_BREAK';
  
  public $isPrefix;
  
  public $type;

  
  public function setIsPrefix($isPrefix)
  {
    $this->isPrefix = $isPrefix;
  }
  
  public function getIsPrefix()
  {
    return $this->isPrefix;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudVisionV1p3beta1TextAnnotationDetectedBreak::class, 'Google_Service_Vision_GoogleCloudVisionV1p3beta1TextAnnotationDetectedBreak');
