<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainConversationTranscript extends \Google\Collection
{
  protected $collection_key = 'transcriptSegments';
  protected $transcriptSegmentsType = GoogleCloudContactcenterinsightsV1mainConversationTranscriptTranscriptSegment::class;
  protected $transcriptSegmentsDataType = 'array';

  
  public function setTranscriptSegments($transcriptSegments)
  {
    $this->transcriptSegments = $transcriptSegments;
  }
  
  public function getTranscriptSegments()
  {
    return $this->transcriptSegments;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainConversationTranscript::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainConversationTranscript');
