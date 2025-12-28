<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerateVideoResponse extends \Google\Collection
{
  protected $collection_key = 'videos';
  
  public $generatedSamples;
  
  public $raiMediaFilteredCount;
  
  public $raiMediaFilteredReasons;
  protected $videosType = GoogleCloudAiplatformV1GenerateVideoResponseVideo::class;
  protected $videosDataType = 'array';

  
  public function setGeneratedSamples($generatedSamples)
  {
    $this->generatedSamples = $generatedSamples;
  }
  
  public function getGeneratedSamples()
  {
    return $this->generatedSamples;
  }
  
  public function setRaiMediaFilteredCount($raiMediaFilteredCount)
  {
    $this->raiMediaFilteredCount = $raiMediaFilteredCount;
  }
  
  public function getRaiMediaFilteredCount()
  {
    return $this->raiMediaFilteredCount;
  }
  
  public function setRaiMediaFilteredReasons($raiMediaFilteredReasons)
  {
    $this->raiMediaFilteredReasons = $raiMediaFilteredReasons;
  }
  
  public function getRaiMediaFilteredReasons()
  {
    return $this->raiMediaFilteredReasons;
  }
  
  public function setVideos($videos)
  {
    $this->videos = $videos;
  }
  
  public function getVideos()
  {
    return $this->videos;
  }
}


class_alias(GoogleCloudAiplatformV1GenerateVideoResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerateVideoResponse');
