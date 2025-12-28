<?php


namespace Google\Service\CloudSearch;

class ResponseDebugInfo extends \Google\Model
{
  
  public $formattedDebugInfo;

  
  public function setFormattedDebugInfo($formattedDebugInfo)
  {
    $this->formattedDebugInfo = $formattedDebugInfo;
  }
  
  public function getFormattedDebugInfo()
  {
    return $this->formattedDebugInfo;
  }
}


class_alias(ResponseDebugInfo::class, 'Google_Service_CloudSearch_ResponseDebugInfo');
