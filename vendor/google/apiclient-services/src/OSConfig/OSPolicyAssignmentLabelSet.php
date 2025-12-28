<?php


namespace Google\Service\OSConfig;

class OSPolicyAssignmentLabelSet extends \Google\Model
{
  
  public $labels;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(OSPolicyAssignmentLabelSet::class, 'Google_Service_OSConfig_OSPolicyAssignmentLabelSet');
