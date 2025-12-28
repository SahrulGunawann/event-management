<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentPageTokenDetectedBreak extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_SPACE = 'SPACE';
  
  public const TYPE_WIDE_SPACE = 'WIDE_SPACE';
  
  public const TYPE_HYPHEN = 'HYPHEN';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentPageTokenDetectedBreak::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentPageTokenDetectedBreak');
