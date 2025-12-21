<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ClassificationMetadata extends \Google\Model
{
  
  public $isMultiLabel;

  
  public function setIsMultiLabel($isMultiLabel)
  {
    $this->isMultiLabel = $isMultiLabel;
  }
  
  public function getIsMultiLabel()
  {
    return $this->isMultiLabel;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ClassificationMetadata::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ClassificationMetadata');
