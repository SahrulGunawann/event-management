<?php


namespace Google\Service\CloudHealthcare;

class GcsDestination extends \Google\Model
{
  
  public const CONTENT_STRUCTURE_CONTENT_STRUCTURE_UNSPECIFIED = 'CONTENT_STRUCTURE_UNSPECIFIED';
  
  public const CONTENT_STRUCTURE_MESSAGE_JSON = 'MESSAGE_JSON';
  
  public const MESSAGE_VIEW_MESSAGE_VIEW_UNSPECIFIED = 'MESSAGE_VIEW_UNSPECIFIED';
  
  public const MESSAGE_VIEW_RAW_ONLY = 'RAW_ONLY';
  
  public const MESSAGE_VIEW_PARSED_ONLY = 'PARSED_ONLY';
  
  public const MESSAGE_VIEW_FULL = 'FULL';
  
  public const MESSAGE_VIEW_SCHEMATIZED_ONLY = 'SCHEMATIZED_ONLY';
  
  public const MESSAGE_VIEW_BASIC = 'BASIC';
  
  public $contentStructure;
  
  public $messageView;
  
  public $uriPrefix;

  
  public function setContentStructure($contentStructure)
  {
    $this->contentStructure = $contentStructure;
  }
  
  public function getContentStructure()
  {
    return $this->contentStructure;
  }
  
  public function setMessageView($messageView)
  {
    $this->messageView = $messageView;
  }
  
  public function getMessageView()
  {
    return $this->messageView;
  }
  
  public function setUriPrefix($uriPrefix)
  {
    $this->uriPrefix = $uriPrefix;
  }
  
  public function getUriPrefix()
  {
    return $this->uriPrefix;
  }
}


class_alias(GcsDestination::class, 'Google_Service_CloudHealthcare_GcsDestination');
