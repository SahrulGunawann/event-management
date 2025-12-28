<?php


namespace Google\Service\ServiceControl;

class SpanContext extends \Google\Model
{
  
  public $spanName;

  
  public function setSpanName($spanName)
  {
    $this->spanName = $spanName;
  }
  
  public function getSpanName()
  {
    return $this->spanName;
  }
}


class_alias(SpanContext::class, 'Google_Service_ServiceControl_SpanContext');
