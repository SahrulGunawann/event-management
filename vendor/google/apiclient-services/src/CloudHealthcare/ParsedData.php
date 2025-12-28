<?php


namespace Google\Service\CloudHealthcare;

class ParsedData extends \Google\Collection
{
  protected $collection_key = 'segments';
  protected $segmentsType = Segment::class;
  protected $segmentsDataType = 'array';

  
  public function setSegments($segments)
  {
    $this->segments = $segments;
  }
  
  public function getSegments()
  {
    return $this->segments;
  }
}


class_alias(ParsedData::class, 'Google_Service_CloudHealthcare_ParsedData');
