<?php


namespace Google\Service\Container;

class ResourceLabels extends \Google\Model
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


class_alias(ResourceLabels::class, 'Google_Service_Container_ResourceLabels');
