<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1ConversationTranscript extends \Google\Collection
{
  protected $collection_key = 'transcriptSegments';
  protected $transcriptSegmentsType = GoogleCloudContactcenterinsightsV1alpha1ConversationTranscriptTranscriptSegment::class;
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


class_alias(GoogleCloudContactcenterinsightsV1alpha1ConversationTranscript::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1ConversationTranscript');
