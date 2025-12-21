<?php


namespace Google\Service\Vision;

class CropHintsAnnotation extends \Google\Collection
{
  protected $collection_key = 'cropHints';
  protected $cropHintsType = CropHint::class;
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


class_alias(CropHintsAnnotation::class, 'Google_Service_Vision_CropHintsAnnotation');
