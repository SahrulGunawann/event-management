<?php


namespace Google\Service\OSConfig;

class PatchInstanceFilterGroupLabel extends \Google\Model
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


class_alias(PatchInstanceFilterGroupLabel::class, 'Google_Service_OSConfig_PatchInstanceFilterGroupLabel');
