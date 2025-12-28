<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedTextSegmentsWithDescription extends \Google\Collection
{
  protected $collection_key = 'textSegment';
  
  public $descriptionType;
  protected $textSegmentType = AppsDynamiteSharedTextSegment::class;
  protected $textSegmentDataType = 'array';

  
  public function setDescriptionType($descriptionType)
  {
    $this->descriptionType = $descriptionType;
  }
  
  public function getDescriptionType()
  {
    return $this->descriptionType;
  }
  
  public function setTextSegment($textSegment)
  {
    $this->textSegment = $textSegment;
  }
  
  public function getTextSegment()
  {
    return $this->textSegment;
  }
}


class_alias(AppsDynamiteSharedTextSegmentsWithDescription::class, 'Google_Service_CloudSearch_AppsDynamiteSharedTextSegmentsWithDescription');
