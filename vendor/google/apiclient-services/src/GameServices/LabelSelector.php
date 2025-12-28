<?php


namespace Google\Service\GameServices;

class LabelSelector extends \Google\Model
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


class_alias(LabelSelector::class, 'Google_Service_GameServices_LabelSelector');
