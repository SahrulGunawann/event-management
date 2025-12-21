<?php


namespace Google\Service\ServiceConsumerManagement;

class V1RemoveVisibilityLabelsResponse extends \Google\Collection
{
  protected $collection_key = 'labels';
  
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


class_alias(V1RemoveVisibilityLabelsResponse::class, 'Google_Service_ServiceConsumerManagement_V1RemoveVisibilityLabelsResponse');
