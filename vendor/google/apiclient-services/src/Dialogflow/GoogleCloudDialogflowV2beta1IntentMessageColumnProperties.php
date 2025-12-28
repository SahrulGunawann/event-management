<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageColumnProperties extends \Google\Model
{
  
  public const HORIZONTAL_ALIGNMENT_HORIZONTAL_ALIGNMENT_UNSPECIFIED = 'HORIZONTAL_ALIGNMENT_UNSPECIFIED';
  
  public const HORIZONTAL_ALIGNMENT_LEADING = 'LEADING';
  
  public const HORIZONTAL_ALIGNMENT_CENTER = 'CENTER';
  
  public const HORIZONTAL_ALIGNMENT_TRAILING = 'TRAILING';
  
  public $header;
  
  public $horizontalAlignment;

  
  public function setHeader($header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
  
  public function setHorizontalAlignment($horizontalAlignment)
  {
    $this->horizontalAlignment = $horizontalAlignment;
  }
  
  public function getHorizontalAlignment()
  {
    return $this->horizontalAlignment;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageColumnProperties::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageColumnProperties');
