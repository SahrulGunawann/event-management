<?php


namespace Google\Service\CloudSearch;

class ResultDebugInfo extends \Google\Model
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


class_alias(ResultDebugInfo::class, 'Google_Service_CloudSearch_ResultDebugInfo');
