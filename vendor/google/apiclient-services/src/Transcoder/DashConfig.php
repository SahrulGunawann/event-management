<?php


namespace Google\Service\Transcoder;

class DashConfig extends \Google\Model
{
  
  public const SEGMENT_REFERENCE_SCHEME_SEGMENT_REFERENCE_SCHEME_UNSPECIFIED = 'SEGMENT_REFERENCE_SCHEME_UNSPECIFIED';
  
  public const SEGMENT_REFERENCE_SCHEME_SEGMENT_LIST = 'SEGMENT_LIST';
  
  public const SEGMENT_REFERENCE_SCHEME_SEGMENT_TEMPLATE_NUMBER = 'SEGMENT_TEMPLATE_NUMBER';
  
  public $segmentReferenceScheme;

  
  public function setSegmentReferenceScheme($segmentReferenceScheme)
  {
    $this->segmentReferenceScheme = $segmentReferenceScheme;
  }
  
  public function getSegmentReferenceScheme()
  {
    return $this->segmentReferenceScheme;
  }
}


class_alias(DashConfig::class, 'Google_Service_Transcoder_DashConfig');
