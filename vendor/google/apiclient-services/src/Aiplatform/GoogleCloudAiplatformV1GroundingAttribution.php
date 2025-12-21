<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GroundingAttribution extends \Google\Model
{
  
  public $confidenceScore;
  protected $segmentType = GoogleCloudAiplatformV1Segment::class;
  protected $segmentDataType = '';
  protected $webType = GoogleCloudAiplatformV1GroundingAttributionWeb::class;
  protected $webDataType = '';

  
  public function setConfidenceScore($confidenceScore)
  {
    $this->confidenceScore = $confidenceScore;
  }
  
  public function getConfidenceScore()
  {
    return $this->confidenceScore;
  }
  
  public function setSegment(GoogleCloudAiplatformV1Segment $segment)
  {
    $this->segment = $segment;
  }
  
  public function getSegment()
  {
    return $this->segment;
  }
  
  public function setWeb(GoogleCloudAiplatformV1GroundingAttributionWeb $web)
  {
    $this->web = $web;
  }
  
  public function getWeb()
  {
    return $this->web;
  }
}


class_alias(GoogleCloudAiplatformV1GroundingAttribution::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GroundingAttribution');
