<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RougeSpec extends \Google\Model
{
  
  public $rougeType;
  
  public $splitSummaries;
  
  public $useStemmer;

  
  public function setRougeType($rougeType)
  {
    $this->rougeType = $rougeType;
  }
  
  public function getRougeType()
  {
    return $this->rougeType;
  }
  
  public function setSplitSummaries($splitSummaries)
  {
    $this->splitSummaries = $splitSummaries;
  }
  
  public function getSplitSummaries()
  {
    return $this->splitSummaries;
  }
  
  public function setUseStemmer($useStemmer)
  {
    $this->useStemmer = $useStemmer;
  }
  
  public function getUseStemmer()
  {
    return $this->useStemmer;
  }
}


class_alias(GoogleCloudAiplatformV1RougeSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RougeSpec');
