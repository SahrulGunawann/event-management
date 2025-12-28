<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1p1alpha1LabelStats extends \Google\Model
{
  
  public $exampleCount;

  
  public function setExampleCount($exampleCount)
  {
    $this->exampleCount = $exampleCount;
  }
  
  public function getExampleCount()
  {
    return $this->exampleCount;
  }
}


class_alias(GoogleCloudDatalabelingV1p1alpha1LabelStats::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1p1alpha1LabelStats');
