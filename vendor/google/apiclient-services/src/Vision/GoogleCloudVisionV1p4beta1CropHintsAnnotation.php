<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1CropHintsAnnotation extends \Google\Collection
{
  protected $collection_key = 'cropHints';
  protected $cropHintsType = GoogleCloudVisionV1p4beta1CropHint::class;
  protected $cropHintsDataType = 'array';

  
  public function setCropHints($cropHints)
  {
    $this->cropHints = $cropHints;
  }
  
  public function getCropHints()
  {
    return $this->cropHints;
  }
}


class_alias(GoogleCloudVisionV1p4beta1CropHintsAnnotation::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1CropHintsAnnotation');
