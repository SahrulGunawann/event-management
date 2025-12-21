<?php


namespace Google\Service\CloudFunctions;

class GoogleCloudFunctionsV2alphaStateMessage extends \Google\Model
{
  
  public $message;
  
  public $severity;
  
  public $type;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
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


class_alias(GoogleCloudFunctionsV2alphaStateMessage::class, 'Google_Service_CloudFunctions_GoogleCloudFunctionsV2alphaStateMessage');
