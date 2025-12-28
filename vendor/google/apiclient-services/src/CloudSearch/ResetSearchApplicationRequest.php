<?php


namespace Google\Service\CloudSearch;

class ResetSearchApplicationRequest extends \Google\Model
{
  protected $debugOptionsType = DebugOptions::class;
  protected $debugOptionsDataType = '';

  
  public function setDebugOptions(DebugOptions $debugOptions)
  {
    $this->debugOptions = $debugOptions;
  }
  
  public function getDebugOptions()
  {
    return $this->debugOptions;
  }
}


class_alias(ResetSearchApplicationRequest::class, 'Google_Service_CloudSearch_ResetSearchApplicationRequest');
