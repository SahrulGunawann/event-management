<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedMessageSearchInfo extends \Google\Collection
{
  protected $collection_key = 'matchedSegmentsInTextBody';
  protected $matchedSegmentsInTextBodyType = AppsDynamiteSharedTextSegmentsWithDescription::class;
  protected $matchedSegmentsInTextBodyDataType = 'array';

  
  public function setMatchedSegmentsInTextBody($matchedSegmentsInTextBody)
  {
    $this->matchedSegmentsInTextBody = $matchedSegmentsInTextBody;
  }
  
  public function getMatchedSegmentsInTextBody()
  {
    return $this->matchedSegmentsInTextBody;
  }
}


class_alias(AppsDynamiteSharedMessageSearchInfo::class, 'Google_Service_CloudSearch_AppsDynamiteSharedMessageSearchInfo');
