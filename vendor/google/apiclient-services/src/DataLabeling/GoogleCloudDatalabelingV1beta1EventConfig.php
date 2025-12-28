<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1EventConfig extends \Google\Collection
{
  protected $collection_key = 'annotationSpecSets';
  
  public $annotationSpecSets;
  
  public $clipLength;
  
  public $overlapLength;

  
  public function setAnnotationSpecSets($annotationSpecSets)
  {
    $this->annotationSpecSets = $annotationSpecSets;
  }
  
  public function getAnnotationSpecSets()
  {
    return $this->annotationSpecSets;
  }
  
  public function setClipLength($clipLength)
  {
    $this->clipLength = $clipLength;
  }
  
  public function getClipLength()
  {
    return $this->clipLength;
  }
  
  public function setOverlapLength($overlapLength)
  {
    $this->overlapLength = $overlapLength;
  }
  
  public function getOverlapLength()
  {
    return $this->overlapLength;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1EventConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1EventConfig');
