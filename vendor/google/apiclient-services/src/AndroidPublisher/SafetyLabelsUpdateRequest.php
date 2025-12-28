<?php


namespace Google\Service\AndroidPublisher;

class SafetyLabelsUpdateRequest extends \Google\Model
{
  
  public $safetyLabels;

  
  public function setSafetyLabels($safetyLabels)
  {
    $this->safetyLabels = $safetyLabels;
  }
  
  public function getSafetyLabels()
  {
    return $this->safetyLabels;
  }
}


class_alias(SafetyLabelsUpdateRequest::class, 'Google_Service_AndroidPublisher_SafetyLabelsUpdateRequest');
