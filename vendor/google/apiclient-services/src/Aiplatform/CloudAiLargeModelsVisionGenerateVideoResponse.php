<?php


namespace Google\Service\Aiplatform;

class CloudAiLargeModelsVisionGenerateVideoResponse extends \Google\Collection
{
  protected $collection_key = 'videos';
  protected $generatedSamplesType = CloudAiLargeModelsVisionMedia::class;
  protected $generatedSamplesDataType = 'array';
  
  public $raiMediaFilteredCount;
  
  public $raiMediaFilteredReasons;
  protected $videosType = CloudAiLargeModelsVisionGenerateVideoResponseVideo::class;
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


class_alias(CloudAiLargeModelsVisionGenerateVideoResponse::class, 'Google_Service_Aiplatform_CloudAiLargeModelsVisionGenerateVideoResponse');
