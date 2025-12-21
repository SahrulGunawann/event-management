<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GroundingSupport extends \Google\Collection
{
  protected $collection_key = 'groundingChunkIndices';
  
  public $confidenceScores;
  
  public $groundingChunkIndices;
  protected $segmentType = GoogleCloudAiplatformV1Segment::class;
  protected $segmentDataType = '';

  
  public function setConfidenceScores($confidenceScores)
  {
    $this->confidenceScores = $confidenceScores;
  }
  
  public function getConfidenceScores()
  {
    return $this->confidenceScores;
  }
  
  public function setGroundingChunkIndices($groundingChunkIndices)
  {
    $this->groundingChunkIndices = $groundingChunkIndices;
  }
  
  public function getGroundingChunkIndices()
  {
    return $this->groundingChunkIndices;
  }
  
  public function setSegment(GoogleCloudAiplatformV1Segment $segment)
  {
    $this->segment = $segment;
  }
  
  public function getSegment()
  {
    return $this->segment;
  }
}


class_alias(GoogleCloudAiplatformV1GroundingSupport::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GroundingSupport');
