<?php


namespace Google\Service\Compute;

class RegionSetLabelsRequest extends \Google\Model
{
  
  public $labelFingerprint;
  
  public $labels;

  
  public function setLabelFingerprint($labelFingerprint)
  {
    $this->labelFingerprint = $labelFingerprint;
  }
  
  public function getLabelFingerprint()
  {
    return $this->labelFingerprint;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(RegionSetLabelsRequest::class, 'Google_Service_Compute_RegionSetLabelsRequest');
