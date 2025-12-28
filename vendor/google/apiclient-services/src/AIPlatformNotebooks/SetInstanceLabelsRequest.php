<?php


namespace Google\Service\AIPlatformNotebooks;

class SetInstanceLabelsRequest extends \Google\Model
{
  
  public $labels = [];

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(SetInstanceLabelsRequest::class, 'Google_Service_AIPlatformNotebooks_SetInstanceLabelsRequest');
