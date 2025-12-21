<?php


namespace Google\Service\CloudDebugger;

class FormatMessage extends \Google\Collection
{
  protected $collection_key = 'parameters';
  
  public $format;
  
  public $parameters;

  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(FormatMessage::class, 'Google_Service_CloudDebugger_FormatMessage');
