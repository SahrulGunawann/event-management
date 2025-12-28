<?php


namespace Google\Service\Compute;

class InstancePropertiesPatch extends \Google\Model
{
  
  public $labels;
  
  public $metadata;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(InstancePropertiesPatch::class, 'Google_Service_Compute_InstancePropertiesPatch');
